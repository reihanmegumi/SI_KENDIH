<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AlldpaController;
use App\Http\Controllers\Api\DpaController;
use App\Http\Controllers\Api\UbhController;
use App\Http\Controllers\Api\GandaNikController;
use App\Http\Controllers\Api\GandaNkkNmController;
use App\Http\Controllers\Api\GandaNkkTglController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\PemilihBaruController;
use App\Http\Controllers\Api\PemilihValidasiController;

Route::get('/dashboard-summary', [DashboardController::class, 'index']);

Route::get('/alldpa', [AlldpaController::class, 'index'])->name('api.alldpa.index');
Route::get('/dpa', [DpaController::class, 'index'])->name('api.dpa.index');

// UBH — datatable saja, update ada di web.php
Route::get('/ubh/datatable', [UbhController::class, 'datatable'])->name('ubh.datatable');

Route::get('/gandanik', [GandaNikController::class, 'index'])->name('api.gandanik.index');
Route::get('/gandankknm', [GandaNkkNmController::class, 'index'])->name('api.gandankknm.index');
Route::get('/gandankktgl', [GandaNkkTglController::class, 'index'])->name('api.gandankktgl.index');

// PEMILIH BARU & VALIDASI
Route::get('/pemilih-baru',     [PemilihBaruController::class,     'index']);
Route::get('/pemilih-validasi', [PemilihValidasiController::class, 'index']);