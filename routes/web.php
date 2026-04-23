<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\AnggaranController;
use App\Http\Controllers\SPPDController;
use App\Http\Controllers\EReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Resource routes for main modules
    Route::resource('pegawai', PegawaiController::class)->except(['show']);
    Route::resource('anggaran', AnggaranController::class)->except(['show']);
    Route::resource('sppd', SPPDController::class);
    // Buku Kendali (Monitoring) - show travel control card per pegawai
    Route::get('sppd/kendali', [SPPDController::class, 'kendali'])->name('sppd.kendali');
    // Additional SPPD actions
    Route::get('sppd/{id}/export', [SPPDController::class, 'export'])->name('sppd.export');
    Route::post('sppd/{id}/approval', [SPPDController::class, 'approval'])->name('sppd.approval');
    Route::post('sppd/{id}/setuju', [SPPDController::class, 'setuju'])->name('sppd.setuju');
    Route::post('sppd/{id}/selesai', [SPPDController::class, 'selesai'])->name('sppd.selesai');
    Route::resource('ereport', EReportController::class)->except(['show']);
    Route::get('e-report/create', [EReportController::class, 'create'])->name('e-report.create');
});

require __DIR__.'/auth.php';
require __DIR__.'/pengaturan.php';
