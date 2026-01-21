<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;

// Redirect root ke login jika belum login, atau ke dashboard jika sudah login
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Semua route harus login dulu (middleware auth)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Karyawan Routes
    Route::get('/karyawan/{karyawan}/enroll-face', [KaryawanController::class, 'enrollFace'])->name('karyawan.enroll-face');
    Route::resource('karyawan', KaryawanController::class);
    
    // Presensi Routes - Route spesifik HARUS di atas resource
    Route::get('/presensi/camera', [PresensiController::class, 'camera'])->name('presensi.camera');
    Route::resource('presensi', PresensiController::class);
    
    // Export & Laporan
    Route::get('/presensi-export/excel', [PresensiController::class, 'exportExcel'])->name('presensi.export');
    Route::get('/laporan', [PresensiController::class, 'laporan'])->name('laporan');
    
    // Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
});

Route::middleware(['guest', 'throttle:5,1'])->group(function () {
    // Login routes dengan max 5 attempts per menit
});

// Auth routes (login, register, dll)
require __DIR__.'/auth.php';