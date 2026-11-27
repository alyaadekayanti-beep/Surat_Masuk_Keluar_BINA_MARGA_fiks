<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wa_notification_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surat_masuk_id')->nullable()->constrained('surat_masuk')->nullOnDelete();
            $table->string('nomor_tujuan');
            $table->string('tipe')->comment('sekretariat | ruangan');
            $table->enum('status', ['success', 'failed'])->default('failed');
            $table->text('pesan')->nullable();
            $table->text('response')->nullable()->comment('Response body dari WA gateway');
            $table->text('error_message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wa_notification_logs');
    }
};
