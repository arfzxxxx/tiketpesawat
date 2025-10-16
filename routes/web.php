<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\FlightController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\CheckinController;
use App\Http\Middleware\IsAdmin;
use App\Models\Flight;
use App\Models\Booking;

// Redirect root ke login
Route::get('/', fn () => redirect('/login'));

// ===============================
// AUTH PROTECTED (butuh login)
// ===============================
Route::middleware(['auth'])->group(function () {

    // Dashboard ringkas
    Route::get('/dashboard', function () {
        $totalFlights  = Flight::count();
        $totalBookings = Booking::count();
        $paidBookings  = Booking::where('payment_status', 'paid')->count();
        return view('dashboard', compact('totalFlights', 'totalBookings', 'paidBookings'));
    })->name('dashboard');

    // Daftar penerbangan
    Route::get('/flights', [FlightController::class, 'index'])->name('flights.index');

    // Booking
    Route::get('/bookings/{flight_id}/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings/{flight_id}',        [BookingController::class, 'store'])->name('bookings.store');

    // Pembayaran
    Route::get('/bookings/{id}/pay',  [BookingController::class, 'pay'])->name('bookings.pay');
    Route::post('/bookings/{id}/pay', [BookingController::class, 'processPayment'])->name('bookings.processPayment');

    // Riwayat
    Route::get('/bookings/history', [BookingController::class, 'history'])->name('bookings.history');

    // Sukses (setelah bayar) – tombol tiket & PDF ada di view
    Route::get('/bookings/success', function () {
        return view('bookings.success');
    })->name('bookings.success');

    // Tiket (QR) di web
    Route::get('/bookings/{id}/ticket', [BookingController::class, 'showTicket'])->name('bookings.ticket');

    // Download PDF tiket
    Route::get('/bookings/{id}/ticket.pdf', [BookingController::class, 'downloadPdf'])->name('bookings.ticket.pdf');
    

    // Logout
    Route::post('/logout', function () {
        Auth::logout();
        return redirect('/login');
    })->name('logout');
});

// ===============================
// ADMIN (scan QR check-in)
// ===============================
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', IsAdmin::class])
    ->group(function () {
        Route::get('/scan',  [CheckinController::class, 'index'])->name('scan');
        Route::post('/check', [CheckinController::class, 'check'])->name('check');
    });

// Auth scaffolding (Breeze/Fortify/Jetstream)
require __DIR__.'/auth.php';
