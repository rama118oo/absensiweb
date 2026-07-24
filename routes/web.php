<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\KelasController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class,'index'])
        ->name('dashboard');

    Route::resource('jurusan', JurusanController::class);
    Route::resource('kelas', KelasController::class);
    Route::resource('mapel', MataPelajaranController::class);
    Route::resource('guru', GuruController::class);
    Route::resource('siswa', SiswaController::class);
    Route::resource('jadwal', JadwalController::class);
    Route::resource('absensi', AbsensiController::class);

    Route::get(
        'absensi/{absensi}/input',
        [AbsensiController::class,'input']
    )->name('absensi.input');

    Route::post(
        'absensi/{absensi}/input',
        [AbsensiController::class,'simpanDetail']
    )->name('absensi.simpan');

    Route::get(
        '/absensi/{absensi}/detail',
        [AbsensiController::class,'detail']
    )->name('absensi.detail');

    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');

    Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])
        ->name('laporan.pdf');

    Route::get('/laporan/excel', [LaporanController::class, 'excel'])
        ->name('laporan.excel');

    Route::resource('users', UserController::class);

});

Route::get('/test', function () {
    return view('test');
});

require __DIR__.'/auth.php';