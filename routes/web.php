<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CleanupTaskController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EcoZoneController;
use App\Http\Controllers\EnvironmentalReportController;
use App\Http\Controllers\RestorationLogController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Anggota 1: Master Zona & Fasilitas RTH
    Route::resource('eco-zones', EcoZoneController::class)->except(['show']);

    // Anggota 2: Laporan Insiden Lingkungan Warga
    Route::resource('environmental-reports', EnvironmentalReportController::class);

    // Anggota 3: Penugasan & Anggaran Petugas Lapangan
    Route::resource('cleanup-tasks', CleanupTaskController::class)->except(['show']);

    // Anggota 4: Verifikasi Pemulihan & Audit Dampak
    Route::resource('restoration-logs', RestorationLogController::class)->except(['show']);
});