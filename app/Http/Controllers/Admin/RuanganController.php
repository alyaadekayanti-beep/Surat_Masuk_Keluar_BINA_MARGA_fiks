<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ruangan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RuanganController extends Controller
{
    public function index(Request $request): View
    {
        $query = Ruangan::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nama_ruangan', 'like', "%{$s}%")
                  ->orWhere('kode_ruangan', 'like', "%{$s}%")
                  ->orWhere('nama_perwakilan', 'like', "%{$s}%");
            });
        }

        $ruangan = $query->orderBy('nama_ruangan')->paginate(15)->withQueryString();

        return view('admin.ruangan.index', compact('ruangan'));
    }

    public function create(): View
    {
        return view('admin.ruangan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_ruangan'    => 'required|string|max:150',
            'kode_ruangan'    => 'nullable|string|max:50',
            'nama_perwakilan' => 'nullable|string|max:150',
            'aktif'           => 'boolean',
        ]);

        Ruangan::create([
            'nama_ruangan'    => $validated['nama_ruangan'],
            'kode_ruangan'    => $validated['kode_ruangan'] ?? null,
            'nama_perwakilan' => $validated['nama_perwakilan'] ?? null,
            'aktif'           => $request->boolean('aktif', true),
        ]);

        return redirect()->route('admin.ruangan.index')
            ->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function edit(Ruangan $ruangan): View
    {
        return view('admin.ruangan.edit', compact('ruangan'));
    }

    public function update(Request $request, Ruangan $ruangan): RedirectResponse
    {
        $validated = $request->validate([
            'nama_ruangan'    => 'required|string|max:150',
            'kode_ruangan'    => 'nullable|string|max:50',
            'nama_perwakilan' => 'nullable|string|max:150',
            'aktif'           => 'boolean',
        ]);

        $ruangan->update([
            'nama_ruangan'    => $validated['nama_ruangan'],
            'kode_ruangan'    => $validated['kode_ruangan'] ?? null,
            'nama_perwakilan' => $validated['nama_perwakilan'] ?? null,
            'aktif'           => $request->boolean('aktif', true),
        ]);

        return redirect()->route('admin.ruangan.index')
            ->with('success', 'Ruangan berhasil diperbarui.');
    }

    public function destroy(Ruangan $ruangan): RedirectResponse
    {
        $ruangan->delete();

        return redirect()->route('admin.ruangan.index')
            ->with('success', 'Ruangan berhasil dihapus.');
    }
}
