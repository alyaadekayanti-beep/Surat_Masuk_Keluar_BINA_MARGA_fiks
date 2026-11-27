<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Mail\SuratMasukDiterima;
use App\Models\Ruangan;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Services\GoogleDriveService;
use App\Services\NomorSuratService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DashboardController extends Controller
{
    public function __construct(
        private readonly GoogleDriveService $drive
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        $query = SuratMasuk::with(['disposisi', 'ruangan'])
            ->where('user_id', $user->id);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('perihal', 'like', "%{$s}%")
                  ->orWhere('no_surat_auto', 'like', "%{$s}%");
            });
        }

        $suratMasuk = $query->latest()->paginate(10)->withQueryString();

        $emailPenerima = SuratMasuk::where(function ($query) use ($user) {
            $query->where('user_id', $user->id)
                ->orWhere('email_pengirim', $user->email);
        })->whereNotNull('email_pengirim')
            ->pluck('email_pengirim')
            ->push($user->email)
            ->filter()
            ->map(fn ($email) => strtolower($email))
            ->unique()
            ->values();

        $suratBalasan = SuratKeluar::whereIn(
            DB::raw('LOWER(email_penerima)'),
            $emailPenerima
        )->latest()->get();

        $stats = [
            'total'    => SuratMasuk::where('user_id', $user->id)->count(),
            'pending'  => SuratMasuk::where('user_id', $user->id)
                            ->whereHas('disposisi', fn ($q) => $q->where('status', 'Pending'))
                            ->count(),
            'diproses' => SuratMasuk::where('user_id', $user->id)
                            ->whereHas('disposisi', fn ($q) => $q->where('status', 'Diproses'))
                            ->count(),
            'selesai'  => SuratMasuk::where('user_id', $user->id)
                            ->whereHas('disposisi', fn ($q) => $q->where('status', 'Selesai'))
                            ->count(),
        ];

        $ruangan = Ruangan::where('aktif', true)->orderBy('nama_ruangan')->get();

        return view('user.dashboard', compact('suratMasuk', 'suratBalasan', 'stats', 'ruangan'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'alamat_pengirim' => 'required|string|max:500',
            'tanggal_surat'   => 'required|date',
            'perihal'         => 'required|string|max:500',
            'no_petunjuk'     => 'nullable|string|max:100',
            'no_paket'        => 'nullable|string|max:100',
            'ruangan_id'      => 'nullable|exists:ruangan,id',
            'file_surat'      => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        $user     = $request->user();
        $filePath = $request->hasFile('file_surat')
            ? $this->drive->upload($request->file('file_surat'), 'surat_masuk')
            : null;

        $nomor = app(NomorSuratService::class)->generate();

        $surat = SuratMasuk::create([
            'no_urut'         => $nomor['no_urut'],
            'no_surat_auto'   => $nomor['no_surat_auto'],
            'alamat_pengirim' => $validated['alamat_pengirim'],
            'email_pengirim'  => $user->email,
            'tanggal_surat'   => $validated['tanggal_surat'],
            'perihal'         => $validated['perihal'],
            'no_petunjuk'     => $validated['no_petunjuk'] ?? null,
            'no_paket'        => $validated['no_paket'] ?? null,
            'file_path'       => $filePath,
            'user_id'         => $user->id,
            'ruangan_id'      => $validated['ruangan_id'] ?? null,
        ]);

        // Kirim email konfirmasi (best-effort)
        try {
            Mail::to($user->email)->send(new SuratMasukDiterima($surat));
        } catch (\Throwable $e) {
            Log::warning('[UserDashboard] Gagal kirim email konfirmasi surat.', [
                'surat_id' => $surat->id,
                'error'    => $e->getMessage(),
            ]);
        }

        return redirect()->route('user.dashboard')
            ->with('success', 'Surat berhasil dikirim. Nomor surat: ' . $nomor['no_surat_auto']);
    }

    /**
     * Download / redirect ke surat balasan.
     * - Jika file ada di Google Drive → redirect ke link download Drive.
     * - Jika file ada di storage lokal → stream file biasa.
     */
    public function downloadReply(Request $request, SuratKeluar $suratKeluar): mixed
    {
        $user = $request->user();

        // Verifikasi kepemilikan: email penerima harus cocok dengan akun
        $emailPenerima = SuratMasuk::where(function ($query) use ($user) {
            $query->where('user_id', $user->id)
                ->orWhere('email_pengirim', $user->email);
        })->whereNotNull('email_pengirim')
            ->pluck('email_pengirim')
            ->push($user->email)
            ->filter()
            ->map(fn ($email) => strtolower(trim($email)));

        abort_unless(
            $suratKeluar->email_penerima
                && $emailPenerima->contains(strtolower(trim($suratKeluar->email_penerima))),
            404
        );

        abort_if(! $suratKeluar->file_path, 404, 'File surat balasan tidak tersedia.');

        // File di Google Drive → stream via service (tidak via link publik)
        if ($suratKeluar->gdrive_file_id && $this->drive->isConfigured()) {
            try {
                return $this->drive->downloadFile($suratKeluar->gdrive_file_id);
            } catch (\Throwable $e) {
                Log::warning('[UserDashboard] Gagal stream dari Drive, fallback ke lokal.', [
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // File lokal
        abort_unless(
            Storage::disk('public')->exists($suratKeluar->file_path),
            404,
            'File surat balasan tidak ditemukan.'
        );

        $path = Storage::disk('public')->path($suratKeluar->file_path);
        return response()->download($path, basename($path));
    }
}
