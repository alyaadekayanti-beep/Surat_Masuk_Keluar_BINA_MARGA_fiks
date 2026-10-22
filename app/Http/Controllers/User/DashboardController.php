<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $query = SuratMasuk::with('disposisi')
            ->where('user_id', $user->id);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('perihal', 'like', "%{$s}%")
                  ->orWhere('no_surat', 'like', "%{$s}%");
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
            \Illuminate\Support\Facades\DB::raw('LOWER(email_penerima)'),
            $emailPenerima
        )->latest()->get();

        $stats = [
            'total'    => SuratMasuk::where('user_id', $user->id)->count(),
            'pending'  => SuratMasuk::where('user_id', $user->id)
                            ->whereHas('disposisi', fn($q) => $q->where('status', 'Pending'))
                            ->count(),
            'diproses' => SuratMasuk::where('user_id', $user->id)
                            ->whereHas('disposisi', fn($q) => $q->where('status', 'Diproses'))
                            ->count(),
            'selesai'  => SuratMasuk::where('user_id', $user->id)
                            ->whereHas('disposisi', fn($q) => $q->where('status', 'Selesai'))
                            ->count(),
        ];

        return view('user.dashboard', compact('suratMasuk', 'suratBalasan', 'stats'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'alamat_pengirim' => 'required|string|max:500',
            'tanggal_surat'   => 'required|date',
            'no_surat'        => 'nullable|string|max:100',
            'perihal'         => 'required|string|max:500',
            'no_petunjuk'     => 'nullable|string|max:100',
            'no_paket'        => 'nullable|string|max:100',
            'file_surat'      => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        $user = $request->user();
        $noUrut = SuratMasuk::whereYear('created_at', now()->year)->count() + 1;
        $filePath = $request->hasFile('file_surat')
            ? $request->file('file_surat')->store('surat_masuk', 'public')
            : null;

        SuratMasuk::create([
            'no_urut'         => $noUrut,
            'alamat_pengirim' => $validated['alamat_pengirim'],
            'email_pengirim'  => $user->email,
            'tanggal_surat'   => $validated['tanggal_surat'],
            'no_surat'        => $validated['no_surat'] ?? null,
            'perihal'         => $validated['perihal'],
            'no_petunjuk'     => $validated['no_petunjuk'] ?? null,
            'no_paket'        => $validated['no_paket'] ?? null,
            'file_path'       => $filePath,
            'user_id'         => $user->id,
        ]);

        return redirect()->route('user.dashboard')
            ->with('success', 'Surat berhasil dikirim dan tercatat pada riwayat Anda.');
    }

    public function downloadReply(Request $request, SuratKeluar $suratKeluar): BinaryFileResponse
    {
        $user = $request->user();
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

        abort_unless(
            $suratKeluar->file_path
                && Storage::disk('public')->exists($suratKeluar->file_path),
            404,
            'File surat balasan tidak ditemukan.'
        );

        $path = Storage::disk('public')->path($suratKeluar->file_path);

        return response()->download($path, basename($path));
    }
}
