
<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\BankAccountController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TermsController as AdminTermsController;
use App\Http\Controllers\Admin\HolidayController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\MotorcycleController;
use App\Http\Controllers\Admin\MotorcycleUnitController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TermsController;
use Illuminate\Support\Facades\Route;

// Public
Route::redirect('/', '/katalog');

// Customer dashboard
Route::get('/dashboard', function () {
    return redirect()->route('catalog.index');
})->middleware(['auth', 'verified'])->name('dashboard');

// Authenticated users
Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Booking
    Route::get('/bookings', [BookingController::class, 'index'])
        ->name('bookings.index');
    Route::get('/bookings/create/{motorcycleUnit}', [BookingController::class, 'create'])
        ->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])
        ->name('bookings.store');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])
        ->name('bookings.show');
    Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])
        ->name('bookings.cancel');
    Route::post('/bookings/{booking}/payments', [PaymentController::class, 'store'])
        ->name('bookings.payments.store');

    // Pembayaran online lewat Midtrans
    Route::post('/bookings/{booking}/payments/online', [MidtransController::class, 'pay'])
        ->name('bookings.payments.online');
    Route::post('/bookings/{booking}/payments/check', [MidtransController::class, 'check'])
        ->name('bookings.payments.check');
    Route::get('/payments/midtrans/finish', [MidtransController::class, 'finish'])
        ->name('payments.midtrans.finish');

});

// Admin
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Pelanggan: daftar dan verifikasi dokumen
        Route::get('/customers', [CustomerController::class, 'index'])
            ->name('customers.index');

        Route::patch('/customers/{user}/verify', [CustomerController::class, 'verify'])
            ->name('customers.verify');

        Route::patch('/customers/{user}/reject', [CustomerController::class, 'reject'])
            ->name('customers.reject');

        Route::resource('motorcycles', MotorcycleController::class)
            ->except('show');

        Route::resource('motorcycle-units', MotorcycleUnitController::class)
            ->except('show');

        // Pengaturan: persen DP, denda telat, syarat ketentuan
        Route::get('/settings', [SettingController::class, 'edit'])
            ->name('settings.edit');
        Route::put('/settings', [SettingController::class, 'update'])
            ->name('settings.update');

        // Hari libur: rental tutup, motor tidak bisa diambil atau dikembalikan
        Route::resource('holidays', HolidayController::class)
            ->only(['index', 'store', 'destroy']);

        // Edit isi halaman Syarat dan Ketentuan
        Route::get('/terms', [AdminTermsController::class, 'edit'])
            ->name('terms.edit');
        Route::put('/terms', [AdminTermsController::class, 'update'])
            ->name('terms.update');
        Route::delete('/terms', [AdminTermsController::class, 'reset'])
            ->name('terms.reset');

        // Rekening tujuan transfer
        Route::resource('bank-accounts', BankAccountController::class)
            ->except('show');

        // Pesanan masuk
        Route::get('/bookings', [AdminBookingController::class, 'index'])
            ->name('bookings.index');
        Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])
            ->name('bookings.show');
        Route::patch('/bookings/{booking}/approve', [AdminBookingController::class, 'approve'])
            ->name('bookings.approve');
        Route::patch('/bookings/{booking}/reject', [AdminBookingController::class, 'reject'])
            ->name('bookings.reject');
        Route::patch('/bookings/{booking}/pickup', [AdminBookingController::class, 'pickup'])
            ->name('bookings.pickup');
        Route::patch('/bookings/{booking}/return', [AdminBookingController::class, 'returnUnit'])
            ->name('bookings.return');
        Route::patch('/bookings/{booking}/damage-cost', [AdminBookingController::class, 'finalizeDamageCost'])
            ->name('bookings.damage-cost');
        Route::patch('/bookings/{booking}/damage-payment/verify', [AdminBookingController::class, 'verifyDamagePayment'])
            ->name('bookings.damage-payment.verify');
        Route::patch('/bookings/{booking}/damage-payment/reject', [AdminBookingController::class, 'rejectDamagePayment'])
            ->name('bookings.damage-payment.reject');

        // Riwayat aktivitas admin: hanya bisa dilihat, tidak ada route untuk mengubah atau menghapus
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])
            ->name('activity-logs.index');

        // Laporan transaksi, hanya untuk transaksi yang berhasil
        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'export'])
            ->name('reports.export');
    });

// Catalog
Route::get('/katalog', [CatalogController::class, 'index'])
    ->name('catalog.index');

Route::get('/motorcycles/{motorcycle}', [CatalogController::class, 'show'])
    ->name('motorcycles.show');
    
Route::get('/terms', [TermsController::class, 'index'])
    ->name('terms.index');

require __DIR__.'/auth.php';
