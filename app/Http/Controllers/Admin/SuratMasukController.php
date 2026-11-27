<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\SuratMasukDiterima;
use App\Models\Ruangan;
use App\Models\SuratMasuk;
use App\Services\ExportService;
use App\Services\GoogleDriveService;
use App\Services\NomorSuratService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class SuratMasukController extends Controller
{
    public function __construct(
        private readonly GoogleDriveService $drive,
        private readonly ExportService      $export,
    ) {}

    public function index(Request $request): View
    {
        $query = SuratMasuk::with(['user', 'disposisi', 'ruangan']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('perihal', 'like', "%{$s}%")
                  ->orWhere('alamat_pengirim', 'like', "%{$s}%")
                  ->orWhere('no_surat_auto', 'like', "%{$s}%")
                  ->orWhere('no_surat', 'like', "%{$s}%");
            });
        }

        if ($request->filled('tahun')) {
            $query->whereYear('tanggal_surat', $request->tahun);
        }

        $suratMasuk = $query->oldest()->paginate(15)->withQueryString();

        return view('admin.surat-masuk.index', compact('suratMasuk'));
    }

    public function create(): View
    {
        $ruangan = Ruangan::where('aktif', true)->orderBy('nama_ruangan')->get();
        return view('admin.surat-masuk.create', compact('ruangan'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'no_berkas'       => 'nullable|string|max:100',
            'alamat_pengirim' => 'required|string|max:500',
            'email_pengirim'  => 'nullable|email|max:255',
            'tanggal_surat'   => 'required|date',
            'perihal'         => 'required|string|max:500',
            'no_petunjuk'     => 'nullable|string|max:100',
            'no_paket'        => 'nullable|string|max:100',
            'ruangan_id'      => 'nullable|exists:ruangan,id',
            'file_surat'      => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        $filePath      = null;
        $gdriveFileId  = null;
        $gdriveUrl     = null;

        if ($request->hasFile('file_surat')) {
            $result       = $this->drive->upload($request->file('file_surat'), 'surat_masuk');
            $filePath     = $result['file_path'];
            $gdriveFileId = $result['gdrive_file_id'];
            $gdriveUrl    = $result['gdrive_url'];
        }
        unset($validated['file_surat']);

        $nomor = app(NomorSuratService::class)->generate();

        $surat = SuratMasuk::create(array_merge($validated, [
            'no_urut'        => $nomor['no_urut'],
            'no_surat_auto'  => $nomor['no_surat_auto'],
            'file_path'      => $filePath,
            'gdrive_file_id' => $gdriveFileId,
            'gdrive_url'     => $gdriveUrl,
        ]));

        // Kirim email konfirmasi ke pengirim jika ada email (best-effort)
        if ($surat->email_pengirim) {
            try {
                Mail::to($surat->email_pengirim)->send(new SuratMasukDiterima($surat));
            } catch (\Throwable $e) {
                Log::warning('[SuratMasukController] Gagal kirim email konfirmasi.', [
                    'surat_id' => $surat->id,
                    'error'    => $e->getMessage(),
                ]);
            }
        }

        return redirect()->route('admin.surat-masuk.index')
            ->with('success', 'Surat masuk berhasil ditambahkan. Nomor: ' . $nomor['no_surat_auto']);
    }

    public function show(SuratMasuk $suratMasuk): View
    {
        $suratMasuk->load(['user', 'disposisi', 'ruangan']);

        // URL aman via controller (tidak ekspos ID Drive ke frontend)
        $fileViewUrl     = $suratMasuk->file_path ? route('admin.surat-masuk.file.view', $suratMasuk) : null;
        $fileDownloadUrl = $suratMasuk->file_path ? route('admin.surat-masuk.file.download', $suratMasuk) : null;
        $hasDrive        = (bool) $suratMasuk->gdrive_file_id;

        return view('admin.surat-masuk.show', compact('suratMasuk', 'fileViewUrl', 'fileDownloadUrl', 'hasDrive'));
    }

    public function edit(SuratMasuk $suratMasuk): View
    {
        $ruangan = Ruangan::where('aktif', true)->orderBy('nama_ruangan')->get();
        return view('admin.surat-masuk.edit', compact('suratMasuk', 'ruangan'));
    }

    public function update(Request $request, SuratMasuk $suratMasuk): RedirectResponse
    {
        $validated = $request->validate([
            'no_berkas'       => 'nullable|string|max:100',
            'alamat_pengirim' => 'required|string|max:500',
            'email_pengirim'  => 'nullable|email|max:255',
            'tanggal_surat'   => 'required|date',
            'perihal'         => 'required|string|max:500',
            'no_petunjuk'     => 'nullable|string|max:100',
            'no_paket'        => 'nullable|string|max:100',
            'ruangan_id'      => 'nullable|exists:ruangan,id',
            'file_surat'      => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        unset($validated['file_surat']);

        if ($request->hasFile('file_surat')) {
            // Hapus file lama lalu upload yang baru
            $this->drive->delete($suratMasuk->file_path, $suratMasuk->gdrive_file_id);
            $result = $this->drive->upload($request->file('file_surat'), 'surat_masuk');
            $validated['file_path']      = $result['file_path'];
            $validated['gdrive_file_id'] = $result['gdrive_file_id'];
            $validated['gdrive_url']     = $result['gdrive_url'];
        }

        $suratMasuk->update($validated);

        return redirect()->route('admin.surat-masuk.index')
            ->with('success', 'Surat masuk berhasil diperbarui.');
    }

    public function destroy(SuratMasuk $suratMasuk): RedirectResponse
    {
        $tahun        = $suratMasuk->created_at->year;
        $filePath     = $suratMasuk->file_path;
        $gdriveFileId = $suratMasuk->gdrive_file_id;

        DB::transaction(function () use ($suratMasuk, $tahun) {
            $suratTahunIni = SuratMasuk::whereYear('created_at', $tahun)
                ->orderBy('created_at')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $suratMasuk->delete();

            $noUrut = 1;
            foreach ($suratTahunIni as $surat) {
                if ($surat->id !== $suratMasuk->id) {
                    $surat->update(['no_urut' => $noUrut++]);
                }
            }
        });

        $this->drive->delete($filePath, $gdriveFileId);

        return redirect()->route('admin.surat-masuk.index')
            ->with('success', 'Surat masuk berhasil dihapus.');
    }

    // ── Ekspor ────────────────────────────────────────────────────────────

    public function exportExcel(Request $request): mixed
    {
        return $this->export->suratMasukExcel($request->only('search', 'tahun'));
    }

    public function exportPdf(Request $request): mixed
    {
        return $this->export->suratMasukPdf($request->only('search', 'tahun'));
    }
}
