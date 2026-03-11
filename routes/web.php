<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\PenggajianController;
use App\Http\Controllers\ArsipController;
use App\Http\Controllers\SlipGajiController;
use App\Http\Controllers\KaryawanDashboardController;
use App\Http\Middleware\AuthenticateAdmin;

/*
|--------------------------------------------------------------------------
| AUTH (LOGIN & LOGOUT)
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| HALAMAN UMUM
|--------------------------------------------------------------------------
*/
Route::get('/panduan', function () {
    return view('panduan.index');
})->name('panduan.index');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (LOGIN + ROLE ADMIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', AuthenticateAdmin::class])->group(function () {

    // Dashboard Admin
    Route::get('/', function () {
        $totalKaryawan   = \App\Models\Karyawan::count();
        $totalAbsensi    = \App\Models\Absensi::count();
        $bulanIni        = date('n');
        $tahunIni        = date('Y');
        $totalPenggajian = 0;

        return view('dashboard', compact(
            'totalKaryawan',
            'totalAbsensi',
            'totalPenggajian',
            'bulanIni',
            'tahunIni'
        ));
    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | KARYAWAN (CRUD ADMIN)
    |--------------------------------------------------------------------------
    */
    Route::resource('karyawan', KaryawanController::class);

    /*
    |--------------------------------------------------------------------------
    | ABSENSI
    |--------------------------------------------------------------------------
    */
    Route::get('/absensi', [AbsensiController::class, 'index'])
        ->name('absensi.index');

    Route::post('/absensi/upload', [AbsensiController::class, 'upload'])
        ->name('absensi.upload');

    Route::delete('/absensi/clear', [AbsensiController::class, 'clear'])
        ->name('absensi.clear');

    Route::delete('/absensi/{id}', [AbsensiController::class, 'destroy'])
        ->name('absensi.destroy');

    /*
    |--------------------------------------------------------------------------
    | PENGGAJIAN
    |--------------------------------------------------------------------------
    */
    Route::get('/penggajian', [PenggajianController::class, 'index'])
        ->name('penggajian.index');

    Route::post('/penggajian/hitung', [PenggajianController::class, 'hitung'])
        ->name('penggajian.hitung');

    Route::get('/penggajian/preview', [PenggajianController::class, 'preview'])
        ->name('penggajian.preview');

    Route::post('/penggajian/simpan-arsip', [PenggajianController::class, 'simpanArsip'])
        ->name('penggajian.simpanArsip');

    Route::post('/penggajian/simpan-slip-db',
        [PenggajianController::class, 'simpanSlipKeDatabase']
    )->name('penggajian.simpanSlipDb');

    Route::get('/penggajian/slip/list',
        [PenggajianController::class, 'listGeneratedSlips']
    )->name('penggajian.slip.list');

    Route::get('/slip/{id}/download',
        [SlipGajiController::class, 'download']
    )->name('slip.download');

    /*
    |--------------------------------------------------------------------------
    | ARSIP
    |--------------------------------------------------------------------------
    */
    Route::get('/arsip', [ArsipController::class, 'index'])
        ->name('arsip.index');

    Route::get('/arsip/{id}', [ArsipController::class, 'detail'])
        ->name('arsip.detail');
});

/*
|--------------------------------------------------------------------------
| KARYAWAN ROUTES (LOGIN KARYAWAN)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/karyawan/dashboard',
        [KaryawanDashboardController::class, 'index']
    )->name('karyawan.dashboard');

    Route::get('/slip-gaji',
        [SlipGajiController::class, 'index']
    )->name('karyawan.slip');
});