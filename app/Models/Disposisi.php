<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Disposisi extends Model
{
    protected $table = 'disposisi';

    protected $fillable = [
        'surat_masuk_id', 'diteruskan_kepada', 'sifat_surat',
        'catatan_instruksi', 'status', 'tanggal_disposisi',
    ];

    protected $casts = [
        'diteruskan_kepada' => 'array',
        'tanggal_disposisi'  => 'datetime',
    ];

    public function suratMasuk(): BelongsTo
    {
        return $this->belongsTo(SuratMasuk::class);
    }
}
