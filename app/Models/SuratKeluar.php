<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratKeluar extends Model
{
    protected $table = 'surat_keluar';

    protected $fillable = [
        'no_urut', 'no_surat_auto', 'no_berkas', 'alamat_penerima', 'email_penerima',
        'tanggal_surat', 'perihal', 'no_petunjuk',
        'no_surat', 'bulan', 'file_path',
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
    ];
}
