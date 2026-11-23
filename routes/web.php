<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudioController;
use Illuminate\Support\Facades\Route;

// Beranda
Route::get('/', [HomeController::class, 'index'])->name('home');

// Daftar Studio
Route::get('/studio', [StudioController::class, 'index'])->name('studios.index');

// Detail Studio; {studio:slug} = cari berdasarkan kolom slug, contoh /studio/studio-a-amplify
Route::get('/studio/{studio:slug}', [StudioController::class, 'show'])->name('studios.show');
