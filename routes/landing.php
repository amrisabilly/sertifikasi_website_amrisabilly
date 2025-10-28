<?php

use App\Http\Controllers\Landing\LandingController;
use App\Http\Controllers\Landing\ArtikelController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing.index');
Route::get('/artikel', [ArtikelController::class, 'index'])->name('landing.artikel.index');
Route::get('/artikel/{slug}', [LandingController::class, 'detail'])->name('landing.artikel.detail');
