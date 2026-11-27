<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\DisposisiDibuat;
use App\Mail\DisposisiSelesai;
use App\Models\Disposisi;
use App\Models\SuratMasuk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class DisposisiController extends Controller
{
    public function store(Request $request, SuratMasuk $suratMasuk): RedirectResponse
    {
        $validated = $request->validate([
            'diteruskan_kepada'   => 'required|array|min:1',
            'diteruskan_kepada.*' => 'string',
            'sifat_surat'         => 'required|in:Biasa,Penting,Rahasia,Segera',
            'catatan_instruksi'   => 'nullable|string|max:1000',
            'status'              => 'required|in:Pending,Diproses,Selesai',
        ], [
            'diteruskan_kepada.required' => 'Pilih minimal satu tujuan penerima disposisi.',
            'sifat_surat.required'       => 'Sifat surat wajib dipilih.',
            'status.required'            => 'Status wajib dipilih.',
        ]);

        $disposisi = Disposisi::updateOrCreate(
            ['surat_masuk_id' => $suratMasuk->id],
            [
                'diteruskan_kepada' => $validated['diteruskan_kepada'],
                'sifat_surat'       => $validated['sifat_surat'],
                'catatan_instruksi' => $validated['catatan_instruksi'] ?? null,
                'status'            => $validated['status'],
                'tanggal_disposisi' => now(),
            ]
        );

        // Kirim notifikasi email ke pengirim surat (best-effort)
        $email = $suratMasuk->email_pengirim ?? $suratMasuk->user?->email;
        if ($email) {
            try {
                $disposisi->load('suratMasuk');

                if ($validated['status'] === 'Selesai') {
                    Mail::to($email)->send(new DisposisiSelesai($disposisi));
                } else {
                    Mail::to($email)->send(new DisposisiDibuat($disposisi));
                }
            } catch (\Throwable $e) {
                Log::warning('[DisposisiController] Gagal kirim email notifikasi disposisi.', [
                    'surat_masuk_id' => $suratMasuk->id,
                    'email'          => $email,
                    'error'          => $e->getMessage(),
                ]);
            }
        }

        return redirect()->route('admin.surat-masuk.index')
            ->with('success', 'Disposisi berhasil disimpan.');
    }

    public function update(Request $request, Disposisi $disposisi): RedirectResponse
    {
        $validated = $request->validate([
            'diteruskan_kepada'   => 'required|array|min:1',
            'diteruskan_kepada.*' => 'string',
            'sifat_surat'         => 'required|in:Biasa,Penting,Rahasia,Segera',
            'catatan_instruksi'   => 'nullable|string|max:1000',
            'status'              => 'required|in:Pending,Diproses,Selesai',
        ]);

        $statusLama = $disposisi->status;

        $disposisi->update([
            'diteruskan_kepada' => $validated['diteruskan_kepada'],
            'sifat_surat'       => $validated['sifat_surat'],
            'catatan_instruksi' => $validated['catatan_instruksi'] ?? null,
            'status'            => $validated['status'],
        ]);

        // Kirim email hanya jika status berubah
        if ($statusLama !== $validated['status']) {
            $suratMasuk = $disposisi->suratMasuk;
            $email = $suratMasuk->email_pengirim ?? $suratMasuk->user?->email;

            if ($email) {
                try {
                    $disposisi->load('suratMasuk');

                    if ($validated['status'] === 'Selesai') {
                        Mail::to($email)->send(new DisposisiSelesai($disposisi));
                    } else {
                        Mail::to($email)->send(new DisposisiDibuat($disposisi));
                    }
                } catch (\Throwable $e) {
                    Log::warning('[DisposisiController] Gagal kirim email update disposisi.', [
                        'disposisi_id' => $disposisi->id,
                        'email'        => $email,
                        'error'        => $e->getMessage(),
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Disposisi berhasil diperbarui.');
    }

    public function cetakPdf(Disposisi $disposisi): mixed
    {
        $disposisi->load('suratMasuk');

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.disposisi.pdf', compact('disposisi'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream('lembar-disposisi-' . $disposisi->id . '.pdf');
    }
}
