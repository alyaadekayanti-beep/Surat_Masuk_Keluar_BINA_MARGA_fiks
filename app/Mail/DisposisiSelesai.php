<?php

namespace App\Mail;

use App\Models\Disposisi;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Email dikirim ke pengirim surat saat status disposisi diubah menjadi 'Selesai'.
 */
class DisposisiSelesai extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public readonly Disposisi $disposisi) {}

    public function envelope(): Envelope
    {
        $noSurat = $this->disposisi->suratMasuk->no_surat_auto ?? '#' . $this->disposisi->suratMasuk->no_urut;

        return new Envelope(
            subject: '[Selesai] Surat Anda Telah Selesai Diproses — ' . $noSurat,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.disposisi-selesai',
        );
    }
}
