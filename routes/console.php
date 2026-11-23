<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudioController;
use Illuminate\Support\Facades\Route;

// Beranda
Route::get('/', [HomeController::class, 'index'])->name('home');

// Daftar Studio (menu "Studio" di navbar)
Route::get('/studio', [StudioController::class, 'index'])->name('studios.index');
