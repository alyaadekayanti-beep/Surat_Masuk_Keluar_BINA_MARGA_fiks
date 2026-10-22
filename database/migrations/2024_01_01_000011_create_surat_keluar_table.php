<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_keluar', function (Blueprint $table) {
            $table->id();
            $table->integer('no_urut')->nullable();
            $table->string('no_berkas')->nullable();
            $table->text('alamat_penerima');
            $table->date('tanggal_surat');
            $table->text('perihal');
            $table->string('no_petunjuk')->nullable();
            $table->string('no_surat')->nullable();
            $table->string('bulan')->nullable();
            $table->string('file_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_keluar');
    }
};
