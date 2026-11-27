<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\DisposisiController;
use App\Http\Controllers\Admin\RuanganController;
use App\Http\Controllers\Admin\SearchController;
use App\Http\Controllers\Admin\SuratKeluarController;
use App\Http\Controllers\Admin\SuratMasukController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\User\DashboardController as UserDashboard;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Landing Page
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Admin Dashboard
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // Surat Masuk
    Route::resource('surat-masuk', SuratMasukController::class);
    Route::get('/surat-masuk/export/excel', [SuratMasukController::class, 'exportExcel'])->name('surat-masuk.export.excel');
    Route::get('/surat-masuk/export/pdf',   [SuratMasukController::class, 'exportPdf'])->name('surat-masuk.export.pdf');

    // Surat Keluar
    Route::resource('surat-keluar', SuratKeluarController::class);
    Route::get('/surat-keluar/export/excel', [SuratKeluarController::class, 'exportExcel'])->name('surat-keluar.export.excel');
    Route::get('/surat-keluar/export/pdf',   [SuratKeluarController::class, 'exportPdf'])->name('surat-keluar.export.pdf');

    // Disposisi
    Route::post('/surat-masuk/{suratMasuk}/disposisi', [DisposisiController::class, 'store'])->name('disposisi.store');
    Route::put('/disposisi/{disposisi}', [DisposisiController::class, 'update'])->name('disposisi.update');
    Route::get('/disposisi/{disposisi}/cetak-pdf', [DisposisiController::class, 'cetakPdf'])->name('disposisi.pdf');

    // Manajemen Ruangan / Unit
    Route::resource('ruangan', RuanganController::class)->except(['show']);

    // Pencarian Global
    Route::get('/search', [SearchController::class, 'index'])->name('search');
});

/*
|--------------------------------------------------------------------------
| User Dashboard
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboard::class, 'index'])->name('dashboard');
    Route::get('/surat-balasan/{suratKeluar}/download', [UserDashboard::class, 'downloadReply'])->name('surat-balasan.download');
    Route::post('/surat-masuk', [UserDashboard::class, 'store'])->name('surat-masuk.store');
});
