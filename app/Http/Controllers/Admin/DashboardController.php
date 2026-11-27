<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Disposisi;
use App\Models\Ruangan;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $bulanIni = now()->month;
        $tahunIni = now()->year;

        $stats = [
            // Total keseluruhan
            'total_surat_masuk'  => SuratMasuk::count(),
            'total_surat_keluar' => SuratKeluar::count(),
            'total_disposisi'    => Disposisi::count(),
            'total_pengguna'     => User::where('role', 'user')->count(),

            // Bulan berjalan (berdasarkan tanggal surat)
            'surat_masuk_bulan'  => SuratMasuk::whereMonth('tanggal_surat', $bulanIni)
                                        ->whereYear('tanggal_surat', $tahunIni)->count(),
            'surat_keluar_bulan' => SuratKeluar::whereMonth('tanggal_surat', $bulanIni)
                                        ->whereYear('tanggal_surat', $tahunIni)->count(),

            // Status disposisi
            'disposisi_pending'  => Disposisi::where('status', 'Pending')->count(),
            'disposisi_diproses' => Disposisi::where('status', 'Diproses')->count(),
            'disposisi_selesai'  => Disposisi::where('status', 'Selesai')->count(),

            // Ruangan
            'total_ruangan'      => Ruangan::where('aktif', true)->count(),
        ];

        $surat_masuk_terbaru  = SuratMasuk::with(['disposisi', 'ruangan'])->latest()->take(5)->get();
        $surat_keluar_terbaru = SuratKeluar::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'stats',
            'surat_masuk_terbaru',
            'surat_keluar_terbaru'
        ));
    }
}
