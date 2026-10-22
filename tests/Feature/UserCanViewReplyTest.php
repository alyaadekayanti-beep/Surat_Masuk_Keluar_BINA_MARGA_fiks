<?php

namespace Tests\Feature;

use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UserCanViewReplyTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_download_reply_sent_to_their_account_email(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('surat_keluar/balasan.pdf', '%PDF-1.4 surat balasan');

        /** @var User $user */
        $user = User::factory()->create(['role' => 'user', 'email' => 'pengguna@example.com']);
        $reply = SuratKeluar::create([
            'alamat_penerima' => 'Pengguna',
            'email_penerima' => $user->email,
            'tanggal_surat' => '2026-10-22',
            'perihal' => 'Surat balasan',
            'file_path' => 'surat_keluar/balasan.pdf',
        ]);

        $this->actingAs($user)
            ->get(route('user.surat-balasan.download', $reply))
            ->assertOk()
            ->assertHeader('content-disposition', 'attachment; filename=balasan.pdf');
    }

    public function test_user_cannot_view_reply_sent_to_another_email(): void
    {
        /** @var User $user */
        $user = User::factory()->create(['role' => 'user', 'email' => 'pengguna@example.com']);
        $reply = SuratKeluar::create([
            'alamat_penerima' => 'Pengguna lain',
            'email_penerima' => 'oranglain@example.com',
            'tanggal_surat' => '2026-10-22',
            'perihal' => 'Surat balasan',
            'file_path' => 'surat_keluar/balasan.pdf',
        ]);

        $this->actingAs($user)
            ->get(route('user.surat-balasan.download', $reply))
            ->assertNotFound();
    }

    public function test_user_can_download_reply_sent_to_email_on_their_incoming_letter(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('surat_keluar/balasan.pdf', '%PDF-1.4 surat balasan');

        /** @var User $user */
        $user = User::factory()->create(['role' => 'user', 'email' => 'akun@example.com']);
        SuratMasuk::create([
            'no_urut' => 1,
            'alamat_pengirim' => 'Pengguna',
            'email_pengirim' => 'pengguna@example.com',
            'tanggal_surat' => '2026-10-20',
            'perihal' => 'Surat permohonan',
            'user_id' => $user->id,
        ]);
        $reply = SuratKeluar::create([
            'alamat_penerima' => 'Pengguna',
            'email_penerima' => 'PENGGUNA@example.com',
            'tanggal_surat' => '2026-10-22',
            'perihal' => 'Surat balasan',
            'file_path' => 'surat_keluar/balasan.pdf',
        ]);

        $this->actingAs($user)
            ->get(route('user.surat-balasan.download', $reply))
            ->assertOk()
            ->assertHeader('content-disposition', 'attachment; filename=balasan.pdf');
    }
}
