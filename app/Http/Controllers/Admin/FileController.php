<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Services\GoogleDriveService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * FileController — Stream file surat ke browser secara aman.
 *
 * File TIDAK diakses via URL publik.
 * Semua request melewati middleware auth + role:admin,
 * sehingga hanya admin yang terautentikasi dapat mengakses file.
 */
class FileController extends Controller
{
    public function __construct(
        private readonly GoogleDriveService $drive
    ) {}

    // ── Surat Masuk ───────────────────────────────────────────────────────

    public function viewSuratMasuk(Request $request, SuratMasuk $suratMasuk): mixed
    {
        return $this->serveFile($suratMasuk->gdrive_file_id, $suratMasuk->file_path, 'inline');
    }

    public function downloadSuratMasuk(Request $request, SuratMasuk $suratMasuk): mixed
    {
        return $this->serveFile($suratMasuk->gdrive_file_id, $suratMasuk->file_path, 'attachment');
    }

    // ── Surat Keluar ──────────────────────────────────────────────────────

    public function viewSuratKeluar(Request $request, SuratKeluar $suratKeluar): mixed
    {
        return $this->serveFile($suratKeluar->gdrive_file_id, $suratKeluar->file_path, 'inline');
    }

    public function downloadSuratKeluar(Request $request, SuratKeluar $suratKeluar): mixed
    {
        return $this->serveFile($suratKeluar->gdrive_file_id, $suratKeluar->file_path, 'attachment');
    }

    // ── Core: stream dari Drive atau lokal ────────────────────────────────

    private function serveFile(?string $gdriveFileId, ?string $localPath, string $disposition): mixed
    {
        abort_if(! $gdriveFileId && ! $localPath, 404, 'File tidak ditemukan.');

        // Prioritas: Google Drive
        if ($gdriveFileId && $this->drive->isConfigured()) {
            try {
                return $disposition === 'inline'
                    ? $this->drive->streamFile($gdriveFileId)
                    : $this->drive->downloadFile($gdriveFileId);
            } catch (\Throwable $e) {
                // Jika Drive gagal, fallback ke lokal
                \Illuminate\Support\Facades\Log::warning('[FileController] Gagal stream dari Drive, fallback ke lokal.', [
                    'gdrive_file_id' => $gdriveFileId,
                    'error'          => $e->getMessage(),
                ]);
            }
        }

        // Fallback: file lokal
        abort_unless(
            $localPath && Storage::disk('public')->exists($localPath),
            404,
            'File tidak ditemukan di server.'
        );

        $fullPath = Storage::disk('public')->path($localPath);
        $mimeType = mime_content_type($fullPath) ?: 'application/octet-stream';
        $filename = basename($localPath);

        return response()->file($fullPath, [
            'Content-Type'        => $mimeType,
            'Content-Disposition' => "{$disposition}; filename=\"{$filename}\"",
            'Cache-Control'       => 'private, no-store',
        ]);
    }
}
