<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layout.app');
})->name('layout');

Route::get('/alldpa', function () {
    return view('alldpa.index');
})->name('alldpa.index');
