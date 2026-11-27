<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SuratMasuk extends Model
{
    protected $table = 'surat_masuk';

    protected $fillable = [
        'no_urut', 'no_surat_auto', 'no_berkas', 'alamat_pengirim', 'email_pengirim',
        'tanggal_surat', 'no_surat', 'perihal', 'no_petunjuk',
        'no_paket', 'file_path', 'gdrive_file_id', 'gdrive_url', 'user_id', 'ruangan_id',
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function disposisi(): HasOne
    {
        return $this->hasOne(Disposisi::class);
    }

    public function ruangan(): BelongsTo
    {
        return $this->belongsTo(Ruangan::class);
    }
}
