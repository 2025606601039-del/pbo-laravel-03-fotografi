<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookingWorkflowController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MediaPackageController;
use App\Http\Controllers\MemberDashboardController;
use App\Http\Controllers\PhotographerController;
use App\Http\Controllers\PublicStudioController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicStudioController::class, 'index'])->name('home');
Route::post('/pemesanan', [BookingController::class, 'store'])->name('public.bookings.store');
Route::get('/booking/{bookingCode}/konfirmasi', [PublicStudioController::class, 'confirmation'])
    ->name('booking.confirmation');
Route::get('/cek-booking', [PublicStudioController::class, 'check'])->name('booking.check');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [RegistrationController::class, 'create'])->name('register');
    Route::post('/register', [RegistrationController::class, 'store'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/member/dashboard', MemberDashboardController::class)
    ->middleware(['auth', 'role:user'])
    ->name('member.dashboard');

Route::prefix('dashboard')->name('dashboard.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', DashboardController::class)->name('index');
    Route::get('/pbo-showcase', [DashboardController::class, 'pboShowcase'])->name('pbo-showcase');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    Route::resource('packages', MediaPackageController::class)
        ->except('show')
        ->parameters(['packages' => 'package']);
    Route::resource('photographers', PhotographerController::class)
        ->except('show')
        ->parameters(['photographers' => 'photographer']);

    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/previews', [BookingWorkflowController::class, 'storePreview'])->name('bookings.previews.store');
    Route::get('/bookings/{booking}/previews/{previewGallery}/download', [BookingWorkflowController::class, 'downloadClean'])->name('bookings.previews.download');
    Route::post('/bookings/{booking}/revisions', [BookingWorkflowController::class, 'storeRevision'])->name('bookings.revisions.store');
    Route::patch('/bookings/{booking}/revisions/{revision}', [BookingWorkflowController::class, 'updateRevisionStatus'])->name('bookings.revisions.update');
    Route::post('/bookings/{booking}/payments', [BookingWorkflowController::class, 'storePayment'])->name('bookings.payments.store');
});
