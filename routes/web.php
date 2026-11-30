<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BloodRequestController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonorRegistrationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Publik
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('home'))->name('home');

// Pendaftaran donor
Route::get('/daftar', [DonorRegistrationController::class, 'showForm'])->name('donor.register');
Route::post('/daftar', [DonorRegistrationController::class, 'store'])->name('donor.store');
Route::get('/tiket/{code}', [DonorRegistrationController::class, 'showTicket'])->name('donor.ticket');
Route::get('/cek-tiket', [DonorRegistrationController::class, 'cekTiket'])->name('donor.check');

// Permintaan darah (publik)
Route::get('/permintaan-darah', [BloodRequestController::class, 'showForm'])->name('request.create');
Route::post('/permintaan-darah', [BloodRequestController::class, 'store'])->name('request.store');
Route::get('/permintaan-darah/sukses/{kode}', [BloodRequestController::class, 'success'])->name('request.success');

// Autentikasi petugas/admin
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Area Admin / Petugas (harus login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Check-in
    Route::post('/checkin', [DashboardController::class, 'checkin'])->name('admin.checkin');

    // Data pendonor
    Route::get('/pendonor', [DashboardController::class, 'donors'])->name('admin.donors');
    Route::get('/pendonor/{code}', [DashboardController::class, 'showDonor'])->name('admin.donors.show');
    Route::post('/pendonor/{code}/pemeriksaan-fisik', [DashboardController::class, 'storePhysicalExam'])
        ->name('admin.donors.physical-exam');
    Route::post('/pendonor/{code}/hasil-donor', [DashboardController::class, 'storeDonation'])
        ->name('admin.donors.donation');

    // Permintaan darah (daftar + ubah status)
    Route::get('/permintaan-darah', [BloodRequestController::class, 'index'])->name('admin.requests');
    Route::post('/permintaan-darah/{bloodRequest}/status', [BloodRequestController::class, 'updateStatus'])
        ->middleware('role:admin')
        ->name('admin.requests.status');
});
