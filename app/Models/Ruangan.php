<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ruangan extends Model
{
    protected $table = 'ruangan';

    protected $fillable = [
        'nama_ruangan',
        'kode_ruangan',
        'nama_perwakilan',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function suratMasuk(): HasMany
    {
        return $this->hasMany(SuratMasuk::class);
    }
}
