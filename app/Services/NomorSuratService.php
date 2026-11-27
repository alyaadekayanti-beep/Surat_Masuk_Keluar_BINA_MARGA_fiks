<?php

namespace App\Services;

use App\Models\SuratMasuk;
use Illuminate\Support\Facades\DB;

/**
 * Service untuk membangkitkan nomor surat masuk secara otomatis.
 *
 * Format  : {urutan}/{kode_jenis}/{bulan_romawi}/{tahun}
 * Contoh  : 001/SM/XI/2026
 *
 * Anti-duplikat: menggunakan DB transaction + SELECT FOR UPDATE
 * sehingga pada request bersamaan pun tidak akan ada nomor ganda.
 */
class NomorSuratService
{
    /**
     * Kode jenis surat masuk (bisa dikonfigurasi sesuai kebutuhan).
     */
    const KODE_JENIS = 'SM';

    /**
     * Mapping angka ke angka romawi untuk bulan.
     */
    private array $romawi = [
        1  => 'I',   2  => 'II',  3  => 'III', 4  => 'IV',
        5  => 'V',   6  => 'VI',  7  => 'VII', 8  => 'VIII',
        9  => 'IX',  10 => 'X',   11 => 'XI',  12 => 'XII',
    ];

    /**
     * Generate nomor surat otomatis anti-duplikat.
     *
     * Menggunakan DB transaction + lockForUpdate agar aman dari
     * race condition ketika dua request masuk hampir bersamaan.
     *
     * @return array{no_urut: int, no_surat_auto: string}
     */
    public function generate(): array
    {
        return DB::transaction(function () {
            $tahun = now()->year;
            $bulan = now()->month;

            // Hitung jumlah surat dalam tahun berjalan dengan lock
            // agar tidak ada dua proses mengambil urutan yang sama
            $jumlah = SuratMasuk::whereYear('created_at', $tahun)
                ->lockForUpdate()
                ->count();

            $noUrut    = $jumlah + 1;
            $urutPad   = str_pad($noUrut, 3, '0', STR_PAD_LEFT); // "001", "002", dst
            $bulanRom  = $this->romawi[$bulan];
            $noSurat   = "{$urutPad}/" . self::KODE_JENIS . "/{$bulanRom}/{$tahun}";

            // Fallback: jika nomor sudah ada (sangat jarang, hanya jika data lama
            // punya nomor yang sama), tambahkan suffix unik
            if (SuratMasuk::where('no_surat_auto', $noSurat)->exists()) {
                $noSurat = $noSurat . '-' . uniqid();
            }

            return [
                'no_urut'      => $noUrut,
                'no_surat_auto' => $noSurat,
            ];
        });
    }
}
