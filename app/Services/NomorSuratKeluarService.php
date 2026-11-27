<?php

namespace App\Services;

use App\Models\SuratKeluar;
use Illuminate\Support\Facades\DB;

/**
 * Service penomoran otomatis surat keluar.
 *
 * Format  : {urutan}/{kode_jenis}/{bulan_romawi}/{tahun}
 * Contoh  : 001/SK/XI/2026
 *
 * Anti-duplikat: DB transaction + SELECT FOR UPDATE.
 */
class NomorSuratKeluarService
{
    const KODE_JENIS = 'SK';

    private array $romawi = [
        1  => 'I',   2  => 'II',  3  => 'III', 4  => 'IV',
        5  => 'V',   6  => 'VI',  7  => 'VII', 8  => 'VIII',
        9  => 'IX',  10 => 'X',   11 => 'XI',  12 => 'XII',
    ];

    public function generate(): array
    {
        return DB::transaction(function () {
            $tahun = now()->year;
            $bulan = now()->month;

            $jumlah = SuratKeluar::whereYear('created_at', $tahun)
                ->lockForUpdate()
                ->count();

            $noUrut   = $jumlah + 1;
            $urutPad  = str_pad($noUrut, 3, '0', STR_PAD_LEFT);
            $bulanRom = $this->romawi[$bulan];
            $noSurat  = "{$urutPad}/" . self::KODE_JENIS . "/{$bulanRom}/{$tahun}";

            if (SuratKeluar::where('no_surat_auto', $noSurat)->exists()) {
                $noSurat = $noSurat . '-' . uniqid();
            }

            return [
                'no_urut'       => $noUrut,
                'no_surat_auto' => $noSurat,
            ];
        });
    }
}
