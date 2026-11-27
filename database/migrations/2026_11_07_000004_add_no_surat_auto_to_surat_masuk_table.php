<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Menambahkan kolom no_surat_auto untuk penomoran otomatis anti-duplikat.
 * Kolom ini di-generate sistem, bukan diisi manual oleh pengguna.
 * Format: {urutan}/{kode_jenis}/{bulan_romawi}/{tahun}  — contoh: 001/SM/XI/2026
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_masuk', function (Blueprint $table) {
            // Kolom nomor surat otomatis dengan constraint UNIQUE agar tidak pernah duplikat
            $table->string('no_surat_auto', 30)
                ->nullable()
                ->unique()
                ->after('no_urut')
                ->comment('Nomor surat otomatis: {urutan}/{kode}/{bulan_romawi}/{tahun}');
        });
    }

    public function down(): void
    {
        Schema::table('surat_masuk', function (Blueprint $table) {
            $table->dropUnique(['no_surat_auto']);
            $table->dropColumn('no_surat_auto');
        });
    }
};
