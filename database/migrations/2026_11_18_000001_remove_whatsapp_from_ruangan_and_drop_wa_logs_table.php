<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Hapus kolom no_wa dari tabel ruangan dan drop tabel wa_notification_logs.
     */
    public function up(): void
    {
        // Drop kolom no_wa dari tabel ruangan jika masih ada
        if (Schema::hasColumn('ruangan', 'no_wa')) {
            Schema::table('ruangan', function (Blueprint $table) {
                $table->dropColumn('no_wa');
            });
        }

        // Drop tabel wa_notification_logs jika masih ada
        Schema::dropIfExists('wa_notification_logs');
    }

    /**
     * Rollback: kembalikan kolom no_wa dan tabel wa_notification_logs.
     */
    public function down(): void
    {
        Schema::table('ruangan', function (Blueprint $table) {
            $table->string('no_wa')->nullable()->after('kode_ruangan');
        });

        Schema::create('wa_notification_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surat_masuk_id')->nullable()->constrained('surat_masuk')->nullOnDelete();
            $table->string('nomor_tujuan');
            $table->string('tipe');
            $table->enum('status', ['success', 'failed'])->default('failed');
            $table->text('pesan')->nullable();
            $table->text('response')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();
        });
    }
};
