
<?php

use App\Http\Controllers\AntreanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarberController;
use App\Http\Controllers\BarberDashboardController;
use App\Http\Controllers\BarberDayOffController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PublicBookingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StudioSettingController;
use App\Http\Controllers\UserController;
use App\Models\Barber;
use App\Models\StudioSetting;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| HOME CUSTOMER
|--------------------------------------------------------------------------
| Website dibuka langsung ke halaman Customer/Home.
| Login Owner atau Barber tidak mengubah halaman utama.
*/

Route::get('/', function () {
    $barbers = Barber::with('user')
        ->where('status', 'aktif')
        ->orderBy('id')
        ->get();

    $studio = StudioSetting::first();

    return view('customer.home', compact('barbers', 'studio'));
})->name('home');


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'store'])
        ->name('login.store');
});

Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| CUSTOMER BOOKING
|--------------------------------------------------------------------------
| Booking dapat diakses tanpa login.
*/

Route::get('/booking', [PublicBookingController::class, 'create'])
    ->name('booking.create');

Route::get('/booking/availability', [PublicBookingController::class, 'availability'])
    ->name('booking.availability');

Route::post('/booking', [PublicBookingController::class, 'store'])
    ->name('booking.store');

Route::get('/booking/confirmation', [PublicBookingController::class, 'confirmation'])
    ->name('booking.confirmation');

Route::get('/booking/track', [PublicBookingController::class, 'tracking'])
    ->name('booking.track');

Route::post('/booking/track', [PublicBookingController::class, 'track'])
    ->name('booking.track.search');


/*
|--------------------------------------------------------------------------
| ADMIN OWNER
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:owner'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Owner
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Manajemen akun internal
        Route::resource('users', UserController::class);

        // Manajemen data barber
        Route::resource('barber', BarberController::class);

        // Manajemen hari libur barber
        Route::resource('barber-days-off', BarberDayOffController::class)
            ->parameters(['barber-days-off' => 'barberDayOff'])
            ->only(['store', 'update', 'destroy']);
        // Booking operasional dipindahkan ke grup akses Owner dan Barber.
        // Antrean operasional dipindahkan ke grup akses Owner dan Barber.
// Data pelanggan
        Route::get('/customers', [CustomerController::class, 'index'])
            ->name('customers.index');

        Route::get('/customers/{no_hp}', [CustomerController::class, 'show'])
            ->name('customers.show');

        // Notifikasi
        Route::get('/notifications', [NotificationController::class, 'index'])
            ->name('notifications.index');

        Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
            ->name('notifications.read');

        Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
            ->name('notifications.read-all');

        // Laporan
        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

        Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])
            ->name('reports.export-pdf');

        // Pengaturan studio
        Route::get('/settings', [StudioSettingController::class, 'index'])
            ->name('settings.index');

        Route::put('/settings', [StudioSettingController::class, 'update'])
            ->name('settings.update');
    });




/*
|--------------------------------------------------------------------------
| OPERASIONAL OWNER & BARBER
|--------------------------------------------------------------------------
| Halaman Booking, Antrean, dan tampilan Jadwal dapat dibuka Owner/Barber.
| Controller membatasi data barber berdasarkan akun yang sedang login.
*/

Route::middleware(['auth', 'role:owner,barber'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('bookings', BookingController::class)
            ->only(['index', 'show']);

        Route::get('/antrean', [AntreanController::class, 'index'])
            ->name('antrean.index');

        Route::patch('/antrean/{booking}/status', [BookingController::class, 'updateStatusAntrean'])
            ->name('antrean.update-status');

        Route::get('/barber-days-off', [BarberDayOffController::class, 'index'])
            ->name('barber-days-off.index');
    });

/*
|--------------------------------------------------------------------------
| BARBER
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:barber'])
    ->prefix('barber')
    ->name('barber.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('barber.dashboard');
        })->name('dashboard');

    });
