<?php

use App\Http\Controllers\AntreanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarberController;
use App\Http\Controllers\BarberDayOffController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PublicBookingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StudioSettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    return match (auth()->user()->role) {
        'owner' => redirect()->route('admin.dashboard'),
        'barber' => redirect()->route('barber.dashboard'),
        default => abort(403, 'Role akun tidak dikenali.'),
    };
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'store'])
        ->name('login.store');
});

Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');


Route::middleware(['auth', 'role:owner'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Owner
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Manajemen Akun Internal
        Route::resource('users', UserController::class);

        // Manajemen Data Barber
        Route::resource('barber', BarberController::class);

        // Manajemen Jadwal Hari Libur Barber
        Route::resource('barber-days-off', BarberDayOffController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        // Manajemen Booking Pelanggan
        Route::resource('bookings', BookingController::class)
            ->only(['index', 'show', 'update']);

        // Manajemen Antrean
        Route::get('/antrean', [AntreanController::class, 'index'])
            ->name('antrean.index');

        // Memperbarui status antrean
        Route::patch('/antrean/{booking}/status', [BookingController::class, 'updateStatusAntrean'])
            ->name('antrean.update-status');

        // Manajemen Data Pelanggan
        Route::get('/customers', [CustomerController::class, 'index'])
            ->name('customers.index');

        Route::get('/customers/{no_hp}', [CustomerController::class, 'show'])
            ->name('customers.show');

        // Manajemen Notifikasi
        Route::get('/notifications', [NotificationController::class, 'index'])
            ->name('notifications.index');

        // Menandai satu notifikasi sebagai sudah dibaca
        Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
            ->name('notifications.read');

        // Menandai semua notifikasi sebagai sudah dibaca
        Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
            ->name('notifications.read-all');

        // Booking Pelanggan Tanpa Login
        Route::get('/booking', [PublicBookingController::class, 'create'])
            ->name('booking.create');

        Route::post('/booking', [PublicBookingController::class, 'store'])
            ->name('booking.store');

        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

        Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])
            ->name('reports.export-pdf');

        // Pengaturan Studio
        Route::get('/settings', [StudioSettingController::class, 'index'])
            ->name('settings.index');

        Route::put('/settings', [StudioSettingController::class, 'update'])
            ->name('settings.update');
    });


Route::middleware(['auth', 'role:barber'])
    ->prefix('barber')
    ->name('barber.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('barber.dashboard');
        })->name('dashboard');
    });
