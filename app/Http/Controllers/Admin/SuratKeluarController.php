<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SuratKeluar;
use App\Services\ExportService;
use App\Services\GoogleDriveService;
use App\Services\NomorSuratKeluarService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SuratKeluarController extends Controller
{
    public function __construct(
        private readonly GoogleDriveService      $drive,
        private readonly NomorSuratKeluarService $nomor,
        private readonly ExportService           $export,
    ) {}

    public function index(Request $request): View
    {
        $query = SuratKeluar::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('perihal', 'like', "%{$s}%")
                  ->orWhere('alamat_penerima', 'like', "%{$s}%")
                  ->orWhere('no_surat_auto', 'like', "%{$s}%")
                  ->orWhere('no_surat', 'like', "%{$s}%");
            });
        }
        if ($request->filled('bulan')) {
            $query->where('bulan', $request->bulan);
        }
        if ($request->filled('tahun')) {
            $query->whereYear('tanggal_surat', $request->tahun);
        }

        $suratKeluar = $query->orderBy('created_at')->orderBy('id')->paginate(15)->withQueryString();

        return view('admin.surat-keluar.index', compact('suratKeluar'));
    }

    public function create(): View
    {
        return view('admin.surat-keluar.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'no_berkas'       => 'nullable|string|max:100',
            'alamat_penerima' => 'required|string|max:500',
            'email_penerima'  => 'required|email|max:255',
            'tanggal_surat'   => 'required|date',
            'perihal'         => 'required|string|max:500',
            'no_petunjuk'     => 'nullable|string|max:100',
            'bulan'           => 'nullable|string|max:20',
            'file_surat'      => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        $filePath     = null;
        $gdriveFileId = null;
        $gdriveUrl    = null;

        if ($request->hasFile('file_surat')) {
            $result       = $this->drive->upload($request->file('file_surat'), 'surat_keluar');
            $filePath     = $result['file_path'];
            $gdriveFileId = $result['gdrive_file_id'];
            $gdriveUrl    = $result['gdrive_url'];
        }

        $nomor = $this->nomor->generate();

        SuratKeluar::create(array_merge($validated, [
            'no_urut'        => $nomor['no_urut'],
            'no_surat_auto'  => $nomor['no_surat_auto'],
            'file_path'      => $filePath,
            'gdrive_file_id' => $gdriveFileId,
            'gdrive_url'     => $gdriveUrl,
        ]));

        return redirect()->route('admin.surat-keluar.index')
            ->with('success', 'Surat keluar berhasil ditambahkan. Nomor: ' . $nomor['no_surat_auto']);
    }

    public function show(SuratKeluar $suratKeluar): View
    {
        $fileViewUrl     = $suratKeluar->file_path ? route('admin.surat-keluar.file.view', $suratKeluar) : null;
        $fileDownloadUrl = $suratKeluar->file_path ? route('admin.surat-keluar.file.download', $suratKeluar) : null;
        $hasDrive        = (bool) $suratKeluar->gdrive_file_id;

        return view('admin.surat-keluar.show', compact('suratKeluar', 'fileViewUrl', 'fileDownloadUrl', 'hasDrive'));
    }

    public function edit(SuratKeluar $suratKeluar): View
    {
        return view('admin.surat-keluar.edit', compact('suratKeluar'));
    }

    public function update(Request $request, SuratKeluar $suratKeluar): RedirectResponse
    {
        $validated = $request->validate([
            'no_berkas'       => 'nullable|string|max:100',
            'alamat_penerima' => 'required|string|max:500',
            'email_penerima'  => 'nullable|email|max:255',
            'tanggal_surat'   => 'required|date',
            'perihal'         => 'required|string|max:500',
            'no_petunjuk'     => 'nullable|string|max:100',
            'bulan'           => 'nullable|string|max:20',
            'file_surat'      => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        if ($request->hasFile('file_surat')) {
            $this->drive->delete($suratKeluar->file_path, $suratKeluar->gdrive_file_id);
            $result = $this->drive->upload($request->file('file_surat'), 'surat_keluar');
            $validated['file_path']      = $result['file_path'];
            $validated['gdrive_file_id'] = $result['gdrive_file_id'];
            $validated['gdrive_url']     = $result['gdrive_url'];
        }

        // no_surat_auto tidak boleh diubah lewat form edit
        $suratKeluar->update($validated);

        return redirect()->route('admin.surat-keluar.index')
            ->with('success', 'Surat keluar berhasil diperbarui.');
    }

    public function destroy(SuratKeluar $suratKeluar): RedirectResponse
    {
        $tahun    = $suratKeluar->created_at->year;
        $filePath = $suratKeluar->file_path;

        DB::transaction(function () use ($suratKeluar, $tahun) {
            $suratTahunIni = SuratKeluar::whereYear('created_at', $tahun)
                ->orderBy('created_at')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $suratKeluar->delete();

            $noUrut = 1;
            foreach ($suratTahunIni as $surat) {
                if ($surat->id !== $suratKeluar->id) {
                    $surat->update(['no_urut' => $noUrut++]);
                }
            }
        });

        $this->drive->delete($filePath, $suratKeluar->gdrive_file_id ?? null);

        return redirect()->route('admin.surat-keluar.index')
            ->with('success', 'Surat keluar berhasil dihapus.');
    }

    // ── Ekspor ────────────────────────────────────────────────────────────

    public function exportExcel(Request $request): mixed
    {
        return $this->export->suratKeluarExcel($request->only('search', 'bulan', 'tahun'));
    }

    public function exportPdf(Request $request): mixed
    {
        return $this->export->suratKeluarPdf($request->only('search', 'bulan', 'tahun'));
    }
}
