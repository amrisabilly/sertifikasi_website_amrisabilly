<?php

use App\Http\Controllers\Auth\AuthenticatedController;
use App\Http\Controllers\Auth\RegistrasiController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthenticatedController::class, 'login'])->name('auth.login');
Route::get('/registrasi', [RegistrasiController::class, 'registrasi'])->name('auth.registrasi'); // Perbaiki typo
Route::post('/registrasi', [RegistrasiController::class, 'store'])->name('auth.registrasi.store'); // Perbaiki typo
Route::post('/login', [AuthenticatedController::class, 'authenticate'])->name('auth.authenticate');
Route::post('/logout', [AuthenticatedController::class, 'logout'])->name('auth.logout');
