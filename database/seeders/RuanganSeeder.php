<?php

namespace Database\Seeders;

use App\Models\Ruangan;
use Illuminate\Database\Seeder;

class RuanganSeeder extends Seeder
{
    public function run(): void
    {
        $ruangan = [
            [
                'nama_ruangan'    => 'Sekretariat',
                'kode_ruangan'    => 'SEKRE',
                'nama_perwakilan' => 'Kepala Sekretariat',
                'aktif'           => true,
            ],
            [
                'nama_ruangan'    => 'Bidang Perencanaan',
                'kode_ruangan'    => 'BID-RENCANA',
                'nama_perwakilan' => 'Kepala Bidang Perencanaan',
                'aktif'           => true,
            ],
            [
                'nama_ruangan'    => 'Bidang Pembangunan',
                'kode_ruangan'    => 'BID-BANGUN',
                'nama_perwakilan' => 'Kepala Bidang Pembangunan',
                'aktif'           => true,
            ],
            [
                'nama_ruangan'    => 'Bidang Pemeliharaan',
                'kode_ruangan'    => 'BID-PELIHARA',
                'nama_perwakilan' => 'Kepala Bidang Pemeliharaan',
                'aktif'           => true,
            ],
            [
                'nama_ruangan'    => 'Subbag Umum & Kepegawaian',
                'kode_ruangan'    => 'SUBBAG-UMUM',
                'nama_perwakilan' => 'Kasubbag Umum',
                'aktif'           => true,
            ],
        ];

        foreach ($ruangan as $data) {
            Ruangan::firstOrCreate(
                ['kode_ruangan' => $data['kode_ruangan']],
                $data
            );
        }
    }
}
