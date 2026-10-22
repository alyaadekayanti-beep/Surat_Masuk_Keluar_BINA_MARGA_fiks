<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        return view('landing');
    }

    public function kirimSurat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'alamat_pengirim' => 'required|string|max:500',
            'email_pengirim'  => 'required|email|max:255',
            'tanggal_surat'   => 'required|date',
            'no_surat'        => 'nullable|string|max:100',
            'perihal'         => 'required|string|max:500',
            'no_petunjuk'     => 'nullable|string|max:100',
            'no_paket'        => 'nullable|string|max:100',
            'file_surat'      => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ], [
            'alamat_pengirim.required' => 'Alamat pengirim wajib diisi.',
            'email_pengirim.required'  => 'Email pengirim wajib diisi.',
            'email_pengirim.email'     => 'Format email tidak valid.',
            'tanggal_surat.required'   => 'Tanggal surat wajib diisi.',
            'perihal.required'         => 'Perihal surat wajib diisi.',
            'file_surat.mimes'         => 'File harus berformat PDF, DOC, DOCX, JPG, atau PNG.',
            'file_surat.max'           => 'Ukuran file maksimal 10MB.',
        ]);

        // Hitung no_urut untuk tahun ini
        $tahun    = now()->year;
        $noUrut   = SuratMasuk::whereYear('created_at', $tahun)->count() + 1;
        $filePath = null;

        if ($request->hasFile('file_surat')) {
            $filePath = $request->file('file_surat')->store('surat_masuk', 'public');
        }

        $surat = SuratMasuk::create([
            'no_urut'         => $noUrut,
            'alamat_pengirim' => $validated['alamat_pengirim'],
            'email_pengirim'  => $validated['email_pengirim'],
            'tanggal_surat'   => $validated['tanggal_surat'],
            'no_surat'        => $validated['no_surat'] ?? null,
            'perihal'         => $validated['perihal'],
            'no_petunjuk'     => $validated['no_petunjuk'] ?? null,
            'no_paket'        => $validated['no_paket'] ?? null,
            'file_path'       => $filePath,
            'user_id'         => null,
        ]);

        // Kirim email konfirmasi (log driver, tidak akan error jika SMTP belum dikonfigurasi)
        try {
            Mail::send('emails.konfirmasi_surat', ['surat' => $surat], function ($message) use ($surat) {
                $message->to($surat->email_pengirim)
                        ->subject('Konfirmasi Pengiriman Surat - ' . $surat->perihal);
            });
        } catch (\Exception $e) {
            // Email gagal tidak menggagalkan pengiriman surat
            \Log::warning('Email konfirmasi gagal dikirim: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Surat berhasil dikirim! Email konfirmasi telah dikirimkan ke ' . $surat->email_pengirim . '.',
            'no_urut' => str_pad($noUrut, 4, '0', STR_PAD_LEFT),
        ]);
    }
}
