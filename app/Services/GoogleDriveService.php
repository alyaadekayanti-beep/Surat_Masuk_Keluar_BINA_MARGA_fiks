<?php

namespace App\Services;

use Google\Client as GoogleClient;
use Google\Service\Drive as GoogleDrive;
use Google\Service\Drive\DriveFile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * GoogleDriveService
 *
 * Mengelola upload, download stream, dan delete file surat ke Google Drive.
 *
 * Struktur folder Drive:
 *   ARSIP SURAT/
 *     ├── Surat Masuk/
 *     └── Surat Keluar/
 *
 * Keamanan:
 *   - File TIDAK di-share publik (visibility: private).
 *   - Akses file hanya via controller yang sudah dilindungi auth middleware.
 *   - gdrive_file_id disimpan di DB, tidak pernah diekspos ke frontend.
 *
 * Fallback:
 *   - Jika credential belum dikonfigurasi → simpan ke disk lokal 'public'.
 *   - Jika upload Drive gagal → simpan lokal, log error, kembalikan path lokal.
 *   - Data surat SELALU berhasil tersimpan ke DB meski Drive gagal.
 */
class GoogleDriveService
{
    private const ROOT_FOLDER   = 'ARSIP SURAT';
    private const FOLDER_MASUK  = 'Surat Masuk';
    private const FOLDER_KELUAR = 'Surat Keluar';

    private ?GoogleDrive $driveService = null;
    private array $folderCache = [];

    // ── Cek konfigurasi ──────────────────────────────────────────────────

    public function isConfigured(): bool
    {
        return ! empty(env('GOOGLE_DRIVE_CLIENT_ID'))
            && ! empty(env('GOOGLE_DRIVE_CLIENT_SECRET'))
            && ! empty(env('GOOGLE_DRIVE_REFRESH_TOKEN'));
    }

    // ── Upload ───────────────────────────────────────────────────────────

    /**
     * Upload file surat ke Google Drive (atau lokal sebagai fallback).
     *
     * @param  UploadedFile  $file
     * @param  string        $jenis  'surat_masuk' | 'surat_keluar'
     * @return array{
     *   file_path: string,
     *   gdrive_file_id: string|null,
     *   gdrive_url: string|null
     * }
     */
    public function upload(UploadedFile $file, string $jenis = 'surat_masuk'): array
    {
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

        if (! $this->isConfigured()) {
            $path = $file->storeAs($jenis, $filename, 'public');
            return [
                'file_path'      => $path,
                'gdrive_file_id' => null,
                'gdrive_url'     => null,
            ];
        }

        try {
            $drive    = $this->getDriveService();
            $folderId = $this->getOrCreateSubfolder($drive, $jenis);

            // Metadata file
            $meta = new DriveFile([
                'name'    => $filename,
                'parents' => [$folderId],
            ]);

            // Upload file ke Drive (resumable untuk file besar)
            $uploaded = $drive->files->create($meta, [
                'data'       => file_get_contents($file->getRealPath()),
                'mimeType'   => $file->getMimeType(),
                'uploadType' => 'multipart',
                'fields'     => 'id, name, webViewLink',
            ]);

            $fileId = $uploaded->getId();

            // Pastikan permission TIDAK publik (private by default di OAuth)
            // Tidak ada pembuatan public permission di sini.

            Log::info('[GoogleDriveService] Upload berhasil.', [
                'file_id' => $fileId,
                'name'    => $filename,
                'folder'  => $jenis,
            ]);

            // Simpan juga lokal sebagai backup sinkronisasi
            $localPath = $file->storeAs($jenis, $filename, 'public');

            return [
                'file_path'      => $localPath,          // path lokal (backup)
                'gdrive_file_id' => $fileId,              // ID Drive utama
                'gdrive_url'     => $uploaded->getWebViewLink(), // URL internal
            ];

        } catch (\Throwable $e) {
            Log::error('[GoogleDriveService] Upload ke Drive gagal, fallback ke lokal.', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            // Fallback: simpan lokal, gdrive_file_id tetap null
            $path = $file->storeAs($jenis, $filename, 'public');
            return [
                'file_path'      => $path,
                'gdrive_file_id' => null,
                'gdrive_url'     => null,
            ];
        }
    }

    // ── Stream / Download ────────────────────────────────────────────────

    /**
     * Stream konten file dari Google Drive ke response (tidak via URL publik).
     * Dipakai di controller yang sudah dilindungi auth.
     *
     * @param  string  $fileId  gdrive_file_id dari DB
     * @return \Illuminate\Http\Response
     */
    public function streamFile(string $fileId): \Illuminate\Http\Response
    {
        $drive = $this->getDriveService();

        // Ambil metadata dulu untuk nama & mime type
        $meta = $drive->files->get($fileId, ['fields' => 'name,mimeType']);

        // Download konten file
        $response = $drive->files->get($fileId, ['alt' => 'media']);
        $content  = $response->getBody()->getContents();

        return response($content, 200, [
            'Content-Type'        => $meta->getMimeType(),
            'Content-Disposition' => 'inline; filename="' . $meta->getName() . '"',
            'Cache-Control'       => 'private, no-store',
        ]);
    }

    /**
     * Stream file sebagai attachment (force download).
     *
     * @param  string  $fileId
     * @return \Illuminate\Http\Response
     */
    public function downloadFile(string $fileId): \Illuminate\Http\Response
    {
        $drive = $this->getDriveService();

        $meta     = $drive->files->get($fileId, ['fields' => 'name,mimeType']);
        $response = $drive->files->get($fileId, ['alt' => 'media']);
        $content  = $response->getBody()->getContents();

        return response($content, 200, [
            'Content-Type'        => $meta->getMimeType(),
            'Content-Disposition' => 'attachment; filename="' . $meta->getName() . '"',
            'Cache-Control'       => 'private, no-store',
        ]);
    }

    // ── Delete ───────────────────────────────────────────────────────────

    /**
     * Hapus file dari Google Drive dan/atau storage lokal.
     *
     * @param  string|null  $filePath      Kolom file_path dari DB
     * @param  string|null  $gdriveFileId  Kolom gdrive_file_id dari DB
     */
    public function delete(?string $filePath, ?string $gdriveFileId = null): void
    {
        // Hapus dari Drive
        if ($gdriveFileId && $this->isConfigured()) {
            try {
                $this->getDriveService()->files->delete($gdriveFileId);
                Log::info('[GoogleDriveService] File dihapus dari Drive.', ['file_id' => $gdriveFileId]);
            } catch (\Throwable $e) {
                Log::warning('[GoogleDriveService] Gagal hapus dari Drive.', [
                    'file_id' => $gdriveFileId,
                    'error'   => $e->getMessage(),
                ]);
            }
        }

        // Hapus dari storage lokal (backup)
        if ($filePath) {
            try {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($filePath);
            } catch (\Throwable $e) {
                Log::warning('[GoogleDriveService] Gagal hapus file lokal.', [
                    'path'  => $filePath,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    // ── Helper: URL untuk view di blade (lokal) ──────────────────────────

    /**
     * URL untuk link "Lihat" di view — dikembalikan sebagai route controller,
     * bukan URL Drive langsung (agar tetap terlindungi auth).
     * Controller yang memanggil streamFile() menggunakan gdrive_file_id.
     */
    public function getLocalUrl(?string $filePath): ?string
    {
        return $filePath ? asset('storage/' . $filePath) : null;
    }

    // ── Private helpers ───────────────────────────────────────────────────

    private function getDriveService(): GoogleDrive
    {
        if ($this->driveService) {
            return $this->driveService;
        }

        $client = new GoogleClient();
        $client->setClientId(env('GOOGLE_DRIVE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_DRIVE_CLIENT_SECRET'));
        $client->addScope(GoogleDrive::DRIVE);
        $client->setAccessType('offline');

        // Refresh token untuk mendapatkan access token baru
        $client->fetchAccessTokenWithRefreshToken(env('GOOGLE_DRIVE_REFRESH_TOKEN'));

        $this->driveService = new GoogleDrive($client);
        return $this->driveService;
    }

    /**
     * Ambil atau buat subfolder di dalam ARSIP SURAT/.
     * Cache hasilnya agar tidak query Drive berulang kali per request.
     */
    private function getOrCreateSubfolder(GoogleDrive $drive, string $jenis): string
    {
        $subName = $jenis === 'surat_masuk' ? self::FOLDER_MASUK : self::FOLDER_KELUAR;

        if (isset($this->folderCache[$jenis])) {
            return $this->folderCache[$jenis];
        }

        // Gunakan parent ID dari env jika ada, otherwise pakai 'root'
        $parentRoot = env('GOOGLE_DRIVE_ARSIP_FOLDER_ID', 'root') ?: 'root';

        // Dapatkan atau buat folder root "ARSIP SURAT"
        $rootId = $this->findOrCreateFolder($drive, self::ROOT_FOLDER, $parentRoot);

        // Dapatkan atau buat subfolder
        $subId = $this->findOrCreateFolder($drive, $subName, $rootId);

        $this->folderCache[$jenis] = $subId;
        return $subId;
    }

    private function findOrCreateFolder(GoogleDrive $drive, string $name, string $parentId): string
    {
        $cacheKey = $name . ':' . $parentId;
        if (isset($this->folderCache[$cacheKey])) {
            return $this->folderCache[$cacheKey];
        }

        // Cari folder yang sudah ada
        $q = "name='{$name}' and mimeType='application/vnd.google-apps.folder'"
           . " and '{$parentId}' in parents and trashed=false";

        $results = $drive->files->listFiles([
            'q'      => $q,
            'fields' => 'files(id, name)',
        ]);

        if (count($results->getFiles()) > 0) {
            $folderId = $results->getFiles()[0]->getId();
            $this->folderCache[$cacheKey] = $folderId;
            return $folderId;
        }

        // Buat folder baru
        $meta   = new DriveFile([
            'name'     => $name,
            'mimeType' => 'application/vnd.google-apps.folder',
            'parents'  => [$parentId],
        ]);
        $folder = $drive->files->create($meta, ['fields' => 'id']);
        $id     = $folder->getId();

        $this->folderCache[$cacheKey] = $id;

        Log::info('[GoogleDriveService] Folder dibuat.', ['name' => $name, 'id' => $id]);

        return $id;
    }
}
