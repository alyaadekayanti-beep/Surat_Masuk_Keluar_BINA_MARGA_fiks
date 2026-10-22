<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Disposisi;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_surat_masuk'  => SuratMasuk::count(),
            'total_surat_keluar' => SuratKeluar::count(),
            'total_disposisi'    => Disposisi::count(),
            'total_pengguna'     => User::where('role', 'user')->count(),
            'surat_masuk_bulan'  => SuratMasuk::whereMonth('created_at', now()->month)->count(),
            'surat_keluar_bulan' => SuratKeluar::whereMonth('created_at', now()->month)->count(),
            'disposisi_pending'  => Disposisi::where('status', 'Pending')->count(),
            'disposisi_selesai'  => Disposisi::where('status', 'Selesai')->count(),
        ];

        $surat_masuk_terbaru  = SuratMasuk::with('disposisi')->latest()->take(5)->get();
        $surat_keluar_terbaru = SuratKeluar::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'surat_masuk_terbaru', 'surat_keluar_terbaru'));
    }
}
