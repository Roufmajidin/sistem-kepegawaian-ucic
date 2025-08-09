<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DosenController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RektoratController;
require __DIR__.'/auth.php';
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PelatihanController;
use App\Http\Controllers\SkalaController;
use App\Models\Dosen;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/login', function () {
    return view('authentication.login');
})->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

// Route::resource('/rektorat', RektoratController::class);
Route::get('/fakultas/{jurusan}', [DosenController::class, 'dosenJurusan'])->name('dosen.jurusan');
Route::get('/dosen', [DosenController::class, 'index'])->name('dosen.index');
Route::get('/dosen/{id}', [DosenController::class, 'show'])->name('dosen.show');

Route::get('/prodi/{id}', [DosenController::class, 'showbyProdi'])->name('dosen.showbyProdi');
Route::get('/prod/form_pengajuan', [DosenController::class, 'formPengajuan'])->name('dosen.form_pengajuan');
// Route::get('/get-pegawai/{id}', [DosenController::class, 'getPegawai'])->name('dosen.getPegawai');
Route::post('/rekognisi/store', [DosenController::class, 'storeRekognisi'])->name('pelatihan.rekognisi');
Route::post('/dosen/{id}/pendidikan', [DosenController::class, 'addPendidikan'])->name('dosen.addPendidikan');
Route::get('/dosen/cv/{id}', [DosenController::class, 'getcv'])->name('dosen.cv');
Route::post('/pengajuan/store', [App\Http\Controllers\DosenController::class, 'storePengajuan']);
Route::get('/search-pegawai', [DosenController::class, 'searchPegawai']);
Route::get('/pengajuan/list', [DosenController::class, 'list']);
Route::get('/dekan/list_pengajuan/{id}', [DosenController::class, 'listPengajuan']);
Route::post('/pengajuan/verifikasi-dekan/{id}', [DosenController::class, 'verifikasiDekan'])->name('pengajuan.verifikasi.dekan');
Route::get('/rektor/list_pengajuan', [DosenController::class, 'listpng'])->name('pengajuan.rektor');
Route::post('/pengajuan/verifikasi-dekan/{id}', [DosenController::class, 'verifikasiDekann'])->name('pengajuan.verifikasi.dekan');
Route::post('/pengajuan/verifikasi-rektor/{id}', [DosenController::class, 'verifikasiRektor'])->name('pengajuan.verifikasi.rektor');
Route::get('/pengajuan/terbaru', [App\Http\Controllers\DosenController::class, 'latest']);
Route::get('/hrd/pegawai', [App\Http\Controllers\DosenController::class, 'pegawai']);
Route::get('/hrd/pegawai/draft', [App\Http\Controllers\DosenController::class, 'draft']);
Route::get('/hrd/create', [App\Http\Controllers\DosenController::class, 'creates'])->name('dosen.create');
Route::post('/dosen', [DosenController::class, 'store'])->name('dosen.store');
Route::get('/jurusan/by-fakultas/{id}', [DosenController::class, 'getJurusan']);
Route::get('/dosens/{id}', [DosenController::class, 'shows']);
// routes/web.php
Route::post('/dosen/updateHRD', [DosenController::class, 'updateHRD'])->name('dosen.updateHRD');
Route::post('/jad/store', [DosenController::class, 'jadstore'])->name('jad.store');

//
// karodi
// Route::get('/dosen/{id}', [DosenController::class, 'showByKaprodi'])->name('dosen.showByKaprodi');
Route::get('/profile', [DosenController::class, 'profile'])->name('dosen.profile');
Route::post('/dosen/{id}/update', [DosenController::class, 'update'])->name('dosen.update');


Route::post('/pelatihan/store', [PelatihanController::class, 'storeSeminar'])->name('pelatihan.store');
Route::post('/organisasi/store', [PelatihanController::class, 'store'])->name('organisasi.store');

Route::get('/seed-skala', [SkalaController::class, 'seedDefaultData']);
