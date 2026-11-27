<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Service untuk mengelola file surat di Google Drive.
 *
 * - Jika Google Drive dikonfigurasi (GOOGLE_DRIVE_CLIENT_ID terisi),
 *   file disimpan ke disk 'google' dan mengembalikan file_id Drive.
 * - Jika belum dikonfigurasi, fallback otomatis ke disk 'public' (lokal)
 *   sehingga aplikasi tetap berjalan normal.
 *
 * File path yang disimpan ke database:
 *   - Drive  : "gdrive:{fileId}"  → dipakai untuk generate link & hapus
 *   - Lokal  : "surat_masuk/xxx.pdf" (relatif ke storage/app/public)
 */
class GoogleDriveService
{
    /** Apakah Google Drive sudah dikonfigurasi di .env */
    public function isConfigured(): bool
    {
        return ! empty(config('filesystems.disks.google.clientId'))
            && ! empty(config('filesystems.disks.google.clientSecret'))
            && ! empty(config('filesystems.disks.google.refreshToken'));
    }

    /**
     * Upload file ke Google Drive (atau lokal jika belum dikonfigurasi).
     *
     * @param  UploadedFile  $file        File yang diupload
     * @param  string        $subfolder   Subfolder tujuan ('surat_masuk' | 'surat_keluar')
     * @return string                     Path/ID yang disimpan ke kolom file_path di DB
     */
    public function upload(UploadedFile $file, string $subfolder = 'surat_masuk'): string
    {
        // Nama unik untuk mencegah tabrakan
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

        if ($this->isConfigured()) {
            return $this->uploadToDrive($file, $subfolder . '/' . $filename);
        }

        // Fallback: simpan ke disk public lokal
        return $file->storeAs($subfolder, $filename, 'public');
    }

    /**
     * Hapus file berdasarkan path yang disimpan di database.
     *
     * @param  string|null  $filePath  Nilai kolom file_path dari DB
     */
    public function delete(?string $filePath): void
    {
        if (! $filePath) {
            return;
        }

        try {
            if ($this->isGdrivePath($filePath)) {
                $fileId = $this->extractFileId($filePath);
                Storage::disk('google')->delete($fileId);
            } else {
                Storage::disk('public')->delete($filePath);
            }
        } catch (\Throwable $e) {
            Log::warning('[GoogleDriveService] Gagal menghapus file.', [
                'file_path' => $filePath,
                'error'     => $e->getMessage(),
            ]);
        }
    }

    /**
     * Dapatkan URL publik / preview Google Drive dari path yang tersimpan.
     * Untuk disk lokal mengembalikan URL storage biasa.
     *
     * @param  string|null  $filePath
     * @return string|null
     */
    public function getUrl(?string $filePath): ?string
    {
        if (! $filePath) {
            return null;
        }

        if ($this->isGdrivePath($filePath)) {
            $fileId = $this->extractFileId($filePath);
            // Link preview Google Drive (tidak memerlukan login jika file di-share)
            return 'https://drive.google.com/file/d/' . $fileId . '/view';
        }

        return asset('storage/' . $filePath);
    }

    /**
     * Dapatkan URL download langsung dari file Drive.
     */
    public function getDownloadUrl(?string $filePath): ?string
    {
        if (! $filePath) {
            return null;
        }

        if ($this->isGdrivePath($filePath)) {
            $fileId = $this->extractFileId($filePath);
            return 'https://drive.google.com/uc?export=download&id=' . $fileId;
        }

        return asset('storage/' . $filePath);
    }

    // ── Private helpers ───────────────────────────────────────────────────

    private function uploadToDrive(UploadedFile $file, string $path): string
    {
        try {
            Storage::disk('google')->putFileAs(
                dirname($path),
                $file,
                basename($path)
            );

            // Ambil metadata dari adapter untuk mendapatkan file ID Drive
            $adapter  = Storage::disk('google')->getAdapter();
            $metadata = $adapter->getMetadata($path);
            $fileId   = $metadata['path'] ?? $path;

            Log::info('[GoogleDriveService] File berhasil diupload ke Drive.', [
                'path'    => $path,
                'file_id' => $fileId,
            ]);

            return 'gdrive:' . $fileId;

        } catch (\Throwable $e) {
            Log::error('[GoogleDriveService] Gagal upload ke Drive, fallback ke lokal.', [
                'error' => $e->getMessage(),
            ]);

            // Fallback ke disk public jika Drive gagal
            $subfolder = dirname($path);
            $filename  = basename($path);
            return $file->storeAs($subfolder, $filename, 'public');
        }
    }

    private function isGdrivePath(string $filePath): bool
    {
        return str_starts_with($filePath, 'gdrive:');
    }

    private function extractFileId(string $filePath): string
    {
        return substr($filePath, strlen('gdrive:'));
    }
}
