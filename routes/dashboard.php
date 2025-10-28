<?php

use App\Http\Controllers\Dashboard\ArtikelController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\DataController;
use App\Http\Controllers\Dashboard\KategoriController;
use App\Http\Controllers\Dashboard\PenulisController;

Route::prefix('dashboard')
    ->name('dashboard.')
    ->middleware('auth') 
    ->group(function () {
        Route::get('/', [DataController::class, 'index'])->name('index');
        Route::resource('/penulis', PenulisController::class);
        Route::resource('/artikel', ArtikelController::class);
        Route::resource('/kategori', KategoriController::class);
    });
