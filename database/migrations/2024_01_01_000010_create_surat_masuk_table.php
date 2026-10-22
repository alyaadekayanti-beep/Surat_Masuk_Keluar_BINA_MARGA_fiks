<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_masuk', function (Blueprint $table) {
            $table->id();
            $table->integer('no_urut')->nullable();
            $table->string('no_berkas')->nullable();
            $table->text('alamat_pengirim');
            $table->string('email_pengirim')->nullable();
            $table->date('tanggal_surat');
            $table->string('no_surat')->nullable();
            $table->text('perihal');
            $table->string('no_petunjuk')->nullable();
            $table->string('no_paket')->nullable();
            $table->string('file_path')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_masuk');
    }
};
