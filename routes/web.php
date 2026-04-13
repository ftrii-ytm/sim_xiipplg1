<?php

use App\Http\Controllers\DataKamarController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| AUTH ADMIN
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class,'login'])->name('login');
Route::post('/login', [AuthController::class,'authenticate']);
Route::post('/logout', [AuthController::class,'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| USER / PELANGGAN (TANPA LOGIN)
|--------------------------------------------------------------------------
*/
// User melihat daftar kamar tersedia
Route::get('/reservasi/kamar', [ReservasiController::class,'kamar'])
    ->name('kamar.index');

// User mengisi form reservasi
Route::get('/reservasi/create/{id_kamar?}', [ReservasiController::class,'create'])
    ->name('reservasi.create');

// User submit reservasi
Route::post('/reservasi', [ReservasiController::class,'store'])
    ->name('reservasi.store');

/*
|--------------------------------------------------------------------------
| ADMIN (LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('datakamar', DataKamarController::class);

    Route::resource('reservasi', ReservasiController::class)
        ->only(['index','update']);
});