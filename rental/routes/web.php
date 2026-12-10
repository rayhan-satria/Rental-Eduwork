
<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\BankAccountController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MotorcycleController;
use App\Http\Controllers\Admin\MotorcycleUnitController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\BookingController;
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

});

// Admin
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('motorcycles', MotorcycleController::class)
            ->except('show');

        Route::resource('motorcycle-units', MotorcycleUnitController::class)
            ->except('show');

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
    });

// Catalog
Route::get('/katalog', [CatalogController::class, 'index'])
    ->name('catalog.index');

Route::get('/motorcycles/{motorcycle}', [CatalogController::class, 'show'])
    ->name('motorcycles.show');
    
Route::get('/terms', [TermsController::class, 'index'])
    ->name('terms.index');

require __DIR__.'/auth.php';
