<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SuratMasuk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SuratMasukController extends Controller
{
    public function index(Request $request): View
    {
        $query = SuratMasuk::with(['user', 'disposisi']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('perihal', 'like', "%{$s}%")
                  ->orWhere('alamat_pengirim', 'like', "%{$s}%")
                  ->orWhere('no_surat', 'like', "%{$s}%");
            });
        }

        if ($request->filled('tahun')) {
            $query->whereYear('tanggal_surat', $request->tahun);
        }

        $suratMasuk = $query->oldest()->paginate(15)->withQueryString();

        return view('admin.surat-masuk.index', compact('suratMasuk'));
    }

    public function create(): View
    {
        return view('admin.surat-masuk.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'no_berkas'       => 'nullable|string|max:100',
            'alamat_pengirim' => 'required|string|max:500',
            'email_pengirim'  => 'nullable|email|max:255',
            'tanggal_surat'   => 'required|date',
            'no_surat'        => 'nullable|string|max:100',
            'perihal'         => 'required|string|max:500',
            'no_petunjuk'     => 'nullable|string|max:100',
            'no_paket'        => 'nullable|string|max:100',
            'file_surat'      => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        $tahun  = now()->year;
        $noUrut = SuratMasuk::whereYear('created_at', $tahun)->count() + 1;

        $filePath = null;
        if ($request->hasFile('file_surat')) {
            $filePath = $request->file('file_surat')->store('surat_masuk', 'public');
        }

        SuratMasuk::create(array_merge($validated, [
            'no_urut'   => $noUrut,
            'file_path' => $filePath,
        ]));

        return redirect()->route('admin.surat-masuk.index')
            ->with('success', 'Surat masuk berhasil ditambahkan.');
    }

    public function show(SuratMasuk $suratMasuk): View
    {
        $suratMasuk->load(['user', 'disposisi']);
        return view('admin.surat-masuk.show', compact('suratMasuk'));
    }

    public function edit(SuratMasuk $suratMasuk): View
    {
        return view('admin.surat-masuk.edit', compact('suratMasuk'));
    }

    public function update(Request $request, SuratMasuk $suratMasuk): RedirectResponse
    {
        $validated = $request->validate([
            'no_berkas'       => 'nullable|string|max:100',
            'alamat_pengirim' => 'required|string|max:500',
            'email_pengirim'  => 'nullable|email|max:255',
            'tanggal_surat'   => 'required|date',
            'no_surat'        => 'nullable|string|max:100',
            'perihal'         => 'required|string|max:500',
            'no_petunjuk'     => 'nullable|string|max:100',
            'no_paket'        => 'nullable|string|max:100',
            'file_surat'      => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        if ($request->hasFile('file_surat')) {
            if ($suratMasuk->file_path) {
                Storage::disk('public')->delete($suratMasuk->file_path);
            }
            $validated['file_path'] = $request->file('file_surat')->store('surat_masuk', 'public');
        }

        $suratMasuk->update($validated);

        return redirect()->route('admin.surat-masuk.index')
            ->with('success', 'Surat masuk berhasil diperbarui.');
    }

    public function destroy(SuratMasuk $suratMasuk): RedirectResponse
    {
        $tahun = $suratMasuk->created_at->year;
        $filePath = $suratMasuk->file_path;

        DB::transaction(function () use ($suratMasuk, $tahun) {
            $suratTahunIni = SuratMasuk::whereYear('created_at', $tahun)
                ->orderBy('created_at')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $suratMasuk->delete();

            $noUrut = 1;
            foreach ($suratTahunIni as $surat) {
                if ($surat->id !== $suratMasuk->id) {
                    $surat->update(['no_urut' => $noUrut++]);
                }
            }
        });

        if ($filePath) {
            Storage::disk('public')->delete($filePath);
        }

        return redirect()->route('admin.surat-masuk.index')
            ->with('success', 'Surat masuk berhasil dihapus.');
    }
}
