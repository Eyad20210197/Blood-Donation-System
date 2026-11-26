<?php

use App\Http\Controllers\Admin\BloodBankCenterController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DonationTypeController as AdminDonationTypeController;
use App\Http\Controllers\Admin\DonorController as AdminDonorController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BBC\CertificateController as BbcCertificateController;
use App\Http\Controllers\BBC\DashboardController as BbcDashboardController;
use App\Http\Controllers\BBC\ReservationController as BbcReservationController;
use App\Http\Controllers\Donor\CenterController as DonorCenterController;
use App\Http\Controllers\Donor\CertificateController as DonorCertificateController;
use App\Http\Controllers\Donor\DashboardController as DonorDashboardController;
use App\Http\Controllers\Donor\DonationTypeController as DonorDonationTypeController;
use App\Http\Controllers\Donor\ProfileController as DonorProfileController;
use App\Http\Controllers\Donor\ReservationController as DonorReservationController;
use App\Http\Controllers\Public\HealthCheckController;
use App\Http\Controllers\Public\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public guest-accessible routes (FR-01)
Route::get('/', [HomeController::class, 'index'])->name('public.home');
Route::get('/health', HealthCheckController::class)->name('health');

// Guest-only authentication routes (FR-02, FR-06)
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

// Authenticated logout route
Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Administrator routes (FR-03, FR-04, FR-05, FR-06)
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('cities', CityController::class)->except(['show']);
        Route::resource('centers', BloodBankCenterController::class);
        Route::resource('donation-types', AdminDonationTypeController::class)->except(['show']);
        Route::get('/donors', [AdminDonorController::class, 'index'])->name('donors.index');
    });

// Donor routes (FR-06.3, FR-07, FR-08, FR-10.4)
Route::middleware(['auth', 'role:donor'])
    ->prefix('donor')
    ->name('donor.')
    ->group(function () {
        Route::get('/dashboard', [DonorDashboardController::class, 'index'])->name('dashboard');

        Route::get('/profile', [DonorProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [DonorProfileController::class, 'update'])->name('profile.update');

        Route::get('/donation-types', [DonorDonationTypeController::class, 'index'])->name('donation-types.index');
        Route::get('/centers', [DonorCenterController::class, 'index'])->name('centers.index');

        Route::get('/reservations', [DonorReservationController::class, 'index'])->name('reservations.index');
        Route::get('/reservations/create', [DonorReservationController::class, 'create'])->name('reservations.create');
        Route::post('/reservations', [DonorReservationController::class, 'store'])->name('reservations.store');
        Route::get('/reservations/{reservation}', [DonorReservationController::class, 'show'])->name('reservations.show');
        Route::post('/reservations/{reservation}/cancel', [DonorReservationController::class, 'cancel'])->name('reservations.cancel');

        Route::get('/certificates', [DonorCertificateController::class, 'index'])->name('certificates.index');
        Route::get('/certificates/{certificate}/download', [DonorCertificateController::class, 'download'])->name('certificates.download');
    });

// Blood Bank Center (BBC) routes (FR-09, FR-10)
Route::middleware(['auth', 'role:bbc'])
    ->prefix('bbc')
    ->name('bbc.')
    ->group(function () {
        Route::get('/dashboard', [BbcDashboardController::class, 'index'])->name('dashboard');

        Route::get('/reservations', [BbcReservationController::class, 'index'])->name('reservations.index');
        Route::get('/reservations/{reservation}', [BbcReservationController::class, 'show'])->name('reservations.show');
        Route::post('/reservations/{reservation}/complete', [BbcReservationController::class, 'complete'])->name('reservations.complete');
        Route::post('/reservations/{reservation}/certificate', [BbcCertificateController::class, 'store'])->name('reservations.certificate.store');
    });
