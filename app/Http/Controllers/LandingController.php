<?php

namespace App\Http\Controllers;

use App\Models\Ruangan;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $ruangan = Ruangan::where('aktif', true)->orderBy('nama_ruangan')->get();
        return view('landing', compact('ruangan'));
    }
}
