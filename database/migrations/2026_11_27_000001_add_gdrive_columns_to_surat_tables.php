<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tambah kolom gdrive_file_id dan gdrive_url ke tabel surat_masuk dan surat_keluar.
 *
 * gdrive_file_id : ID file unik dari Google Drive API (dipakai untuk stream/delete)
 * gdrive_url     : URL preview Drive — hanya dipakai internal (tidak dipublikasikan)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_masuk', function (Blueprint $table) {
            if (! Schema::hasColumn('surat_masuk', 'gdrive_file_id')) {
                $table->string('gdrive_file_id')->nullable()->after('file_path')
                      ->comment('Google Drive File ID, null jika file di storage lokal');
            }
            if (! Schema::hasColumn('surat_masuk', 'gdrive_url')) {
                $table->string('gdrive_url', 512)->nullable()->after('gdrive_file_id')
                      ->comment('URL internal Drive — diakses via controller, tidak dipublikasi');
            }
        });

        Schema::table('surat_keluar', function (Blueprint $table) {
            if (! Schema::hasColumn('surat_keluar', 'gdrive_file_id')) {
                $table->string('gdrive_file_id')->nullable()->after('file_path')
                      ->comment('Google Drive File ID, null jika file di storage lokal');
            }
            if (! Schema::hasColumn('surat_keluar', 'gdrive_url')) {
                $table->string('gdrive_url', 512)->nullable()->after('gdrive_file_id')
                      ->comment('URL internal Drive — diakses via controller, tidak dipublikasi');
            }
        });
    }

    public function down(): void
    {
        Schema::table('surat_masuk', function (Blueprint $table) {
            $table->dropColumn(['gdrive_file_id', 'gdrive_url']);
        });

        Schema::table('surat_keluar', function (Blueprint $table) {
            $table->dropColumn(['gdrive_file_id', 'gdrive_url']);
        });
    }
};
