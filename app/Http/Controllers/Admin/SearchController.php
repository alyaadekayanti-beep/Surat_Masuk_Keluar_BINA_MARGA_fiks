<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $keyword    = $request->get('q', '');
        $jenis      = $request->get('jenis', 'semua');   // semua | masuk | keluar
        $tahun      = $request->get('tahun', '');
        $dateFrom   = $request->get('date_from', '');
        $dateTo     = $request->get('date_to', '');
        $status     = $request->get('status', '');       // khusus surat masuk

        $suratMasuk  = collect();
        $suratKeluar = collect();

        if ($keyword !== '' || $tahun || $dateFrom || $dateTo || $status) {

            // ── Surat Masuk ──────────────────────────────────────────────
            if (in_array($jenis, ['semua', 'masuk'])) {
                $q = SuratMasuk::with(['disposisi', 'ruangan']);

                if ($keyword) {
                    $q->where(function ($sub) use ($keyword) {
                        $sub->where('perihal', 'like', "%{$keyword}%")
                            ->orWhere('alamat_pengirim', 'like', "%{$keyword}%")
                            ->orWhere('no_surat_auto', 'like', "%{$keyword}%")
                            ->orWhere('no_berkas', 'like', "%{$keyword}%")
                            ->orWhere('no_petunjuk', 'like', "%{$keyword}%");
                    });
                }
                if ($tahun)    { $q->whereYear('tanggal_surat', $tahun); }
                if ($dateFrom) { $q->whereDate('tanggal_surat', '>=', $dateFrom); }
                if ($dateTo)   { $q->whereDate('tanggal_surat', '<=', $dateTo); }
                if ($status) {
                    if ($status === 'belum') {
                        $q->doesntHave('disposisi');
                    } else {
                        $q->whereHas('disposisi', fn ($d) => $d->where('status', $status));
                    }
                }

                $suratMasuk = $q->latest('tanggal_surat')->get();
            }

            // ── Surat Keluar ─────────────────────────────────────────────
            if (in_array($jenis, ['semua', 'keluar'])) {
                $q = SuratKeluar::query();

                if ($keyword) {
                    $q->where(function ($sub) use ($keyword) {
                        $sub->where('perihal', 'like', "%{$keyword}%")
                            ->orWhere('alamat_penerima', 'like', "%{$keyword}%")
                            ->orWhere('no_surat_auto', 'like', "%{$keyword}%")
                            ->orWhere('no_surat', 'like', "%{$keyword}%")
                            ->orWhere('no_berkas', 'like', "%{$keyword}%");
                    });
                }
                if ($tahun)    { $q->whereYear('tanggal_surat', $tahun); }
                if ($dateFrom) { $q->whereDate('tanggal_surat', '>=', $dateFrom); }
                if ($dateTo)   { $q->whereDate('tanggal_surat', '<=', $dateTo); }

                $suratKeluar = $q->latest('tanggal_surat')->get();
            }
        }

        $totalHasil = $suratMasuk->count() + $suratKeluar->count();

        return view('admin.search.index', compact(
            'suratMasuk', 'suratKeluar',
            'keyword', 'jenis', 'tahun', 'dateFrom', 'dateTo', 'status',
            'totalHasil'
        ));
    }
}
