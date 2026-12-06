<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\DamageReportController as AdminDamageReportController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\InventoryController as AdminInventoryController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;
use App\Http\Controllers\Admin\StudioController as AdminStudioController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\DamageReportController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\StudioController;
use Illuminate\Support\Facades\Route;

// Customer Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/studios', [StudioController::class, 'index'])->name('studios.index');
Route::get('/studios/{slug}', [StudioController::class, 'show'])->name('studios.show');

Route::get('/kalender', [CalendarController::class, 'index'])->name('calendar.index');

Route::get('/reservasi/buat', [ReservationController::class, 'create'])->name('reservations.create');
Route::post('/reservasi', [ReservationController::class, 'store'])->name('reservations.store');
Route::get('/reservasi-saya', [ReservationController::class, 'index'])->name('reservations.index');
Route::get('/reservasi-saya/{code}', [ReservationController::class, 'show'])->name('reservations.show');
Route::post('/reservasi-saya/{code}/batal', [ReservationController::class, 'cancel'])->name('reservations.cancel');
Route::post('/reservasi-saya/{code}/bukti-pembayaran', [ReservationController::class, 'uploadProof'])->name('reservations.upload-proof');

Route::get('/lapor-kerusakan', [DamageReportController::class, 'index'])->name('damage-reports.index');
Route::post('/lapor-kerusakan', [DamageReportController::class, 'store'])->name('damage-reports.store');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
Route::post('/daftar', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/profil', [AuthController::class, 'profile'])->name('profile.index');
Route::post('/profil', [AuthController::class, 'updateProfile'])->name('profile.update');
Route::post('/profil/password', [AuthController::class, 'updatePassword'])->name('profile.password');

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/studios', [AdminStudioController::class, 'index'])->name('studios.index');
    Route::get('/studios/create', [AdminStudioController::class, 'create'])->name('studios.create');
    Route::get('/studios/{slug}/edit', [AdminStudioController::class, 'edit'])->name('studios.edit');
    Route::post('/studios', [AdminStudioController::class, 'store'])->name('studios.store');

    Route::get('/jadwal', [AdminScheduleController::class, 'index'])->name('schedule.index');
    Route::post('/jadwal', [AdminScheduleController::class, 'store'])->name('schedule.store');
    Route::post('/jadwal/unblock', [AdminScheduleController::class, 'unblock'])->name('schedule.unblock');

    Route::get('/reservasi', [AdminReservationController::class, 'index'])->name('reservations.index');
    Route::post('/reservasi/{code}/status', [AdminReservationController::class, 'updateStatus'])->name('reservations.status');
    Route::post('/reservasi/{code}/pembayaran', [AdminReservationController::class, 'updatePayment'])->name('reservations.payment');

    Route::get('/inventaris', [AdminInventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventaris', [AdminInventoryController::class, 'store'])->name('inventory.store');

    Route::get('/laporan-kerusakan', [AdminDamageReportController::class, 'index'])->name('reports.index');
    Route::post('/laporan-kerusakan/{code}', [AdminDamageReportController::class, 'update'])->name('reports.update');
});
