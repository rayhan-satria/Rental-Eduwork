
<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MotorcycleController;
use App\Http\Controllers\Admin\MotorcycleUnitController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/', function () {
    return view('welcome');
});

// Customer dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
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
    });

// Catalog
Route::get('/katalog', [CatalogController::class, 'index'])
    ->name('catalog.index');

Route::get('/motorcycles/{motorcycle}', [CatalogController::class, 'show'])
    ->name('motorcycles.show');
    
require __DIR__.'/auth.php';
