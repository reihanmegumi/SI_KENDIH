<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UbhController;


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

Route::get('/ubh', function () {
    return view('ubh.index');
})->name('ubh.index');

Route::patch('/ubh/{id}', [UbhController::class, 'update'])
    ->name('ubh.update');

Route::get('/gandanik', function () {
    return view('gandanik.index');
})->name('gandanik.index');

Route::get('/gandankknm', function () {
    return view('gandankknm.index');
})->name('gandankknm.index');

Route::get('/gandankktgl', function () {
    return view('gandankktgl.index');
})->name('gandankktgl.index');
