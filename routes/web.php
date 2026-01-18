<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MateriKuliahController;
use App\Http\Controllers\RuangKuliahController;
use App\Http\Controllers\NilaiController;

Route::get('/login', [AuthController::class,'showLogin'])->name('login'); //buka halaman login
Route::post('/login', [AuthController::class,'login']); //submit login
Route::post('/logout',[AuthController::class,'logout'])->name('logout');

Route::middleware('auth')->group(function(){ //proteksi route agar hanya bisa diakses jika sudah login
    // Dashboard
    Route::get('/', [DashboardController::class,'index'])->name('dashboard');
    Route::get('/dashboard',[DashboardController::class,'index']);

    Route::resource('jadwal', JadwalController::class); 

    Route::resource('mahasiswa', MahasiswaController::class);

    route::resource('materi', MateriKuliahController::class);
    Route::post('/materi', [MateriKuliahController::class, 'store'])->name('materi.store');

    Route::resource('ruang', RuangKuliahController::class);

    route::resource('nilai', NilaiController::class);
    Route::put('/nilai/{id}', [NilaiController::class, 'update'])
    ->name('nilai.update');


}); 