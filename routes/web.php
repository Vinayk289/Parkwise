<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ParkingLotController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/live-map', [HomeController::class, 'liveMap'])->name('live-map');
Route::get('/live-parking/{id}', [HomeController::class, 'liveParking'])->name('live-parking');
Route::get('/pricing', [HomeController::class, 'pricing'])->name('pricing');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/features', [HomeController::class, 'features'])->name('features');

// API endpoint: returns live parking lot data as JSON (used for real-time polling)
Route::get('/api/parking-lots', [HomeController::class, 'liveMapData'])->name('api.parking-lots');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/book', [BookingController::class, 'store'])->name('book.store');
    Route::post('/booking/{id}/extend', [BookingController::class, 'extend'])->name('booking.extend');
    Route::post('/booking/{id}/checkout', [BookingController::class, 'checkout'])->name('booking.checkout');
    Route::post('/booking/{id}/checkin', [BookingController::class, 'checkIn'])->name('booking.checkin');
    Route::post('/booking/{id}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');
    Route::post('/vendor/payment-info', [DashboardController::class, 'updatePaymentInfo'])->name('vendor.update-payment-info');
    Route::post('/vendor/parking-lot', [DashboardController::class, 'storeParkingLot'])->name('vendor.store-parking-lot');
    Route::post('/vendor/booking/{id}/approve', [DashboardController::class, 'approveBooking'])->name('vendor.approve-booking');
    Route::post('/vendor/booking/{id}/reject', [DashboardController::class, 'rejectBooking'])->name('vendor.reject-booking');
    Route::post('/vendor/booking/{id}/checkin', [DashboardController::class, 'vendorCheckIn'])->name('vendor.checkin');
    Route::post('/vendor/booking/{id}/checkout', [DashboardController::class, 'vendorCheckout'])->name('vendor.checkout');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Vehicle management
    Route::post('/vehicles', [DashboardController::class, 'storeVehicle'])->name('vehicles.store');
    Route::delete('/vehicles/{id}', [DashboardController::class, 'deleteVehicle'])->name('vehicles.delete');
});

require __DIR__.'/auth.php';
