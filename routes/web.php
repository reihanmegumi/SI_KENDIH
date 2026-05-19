<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UbhController;
use App\Http\Controllers\Api\GandaNikController;
use App\Http\Controllers\Api\GandaNkkNmController;
use App\Http\Controllers\Api\GandaNkkTglController;
use App\Http\Controllers\Api\PemilihBaruController;
use App\Http\Controllers\Api\PemilihValidasiController;
use App\Http\Controllers\PemilihController;

Route::get('/', function () {
    return view('home.index');
})->name('home.index');

Route::get('/dashboard', function () {
    return view('dashboard.index');
})->name('dashboard.index');

Route::get('/alldpa', function () {
    return view('alldpa.index');
})->name('alldpa.index');

Route::get('/dpa', function () {
    return view('dpa.index');
})->name('dpa.index');

// UBH
Route::get('/ubh', [UbhController::class, 'index'])->name('ubh.index');
Route::patch('/ubh/{id}', [UbhController::class, 'update'])->name('ubh.update');

// GANDA
Route::get('/gandanik', function () {
    return view('gandanik.index');
})->name('gandanik.index');

Route::get('/gandankknm', function () {
    return view('gandankknm.index');
})->name('gandankknm.index');

Route::get('/gandankktgl', function () {
    return view('gandankktgl.index');
})->name('gandankktgl.index');

Route::patch('/gandanik/{id}',    [GandaNikController::class,   'update'])->name('gandanik.update');
Route::patch('/gandankknm/{id}',  [GandaNkkNmController::class, 'update'])->name('gandankknm.update');
Route::patch('/gandankktgl/{id}', [GandaNkkTglController::class,'update'])->name('gandankktgl.update');

// PEMILIH BARU
Route::get('/pemilihbaru', function () {
    return view('pemilihbaru.index');
})->name('pemilihbaru.index');

// PEMILIH VALIDASI
Route::get('/pemilihvalidasi', function () {
    return view('pemilihvalidasi.index');
})->name('pemilihvalidasi.index');

//EKSPORT DATA UBH
Route::get('/export-pemilih', [UbhController::class, 'exportData'])->name('export.pemilih');