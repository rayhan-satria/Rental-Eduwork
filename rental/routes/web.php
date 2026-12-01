<?php
use App\Http\Controllers\Admin\MotorcycleController;
use App\Http\Controllers\Admin\MotorcycleUnitController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CatalogController;
<<<<<<< Updated upstream
=======
use App\Http\Controllers\BookingController;
>>>>>>> Stashed changes
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
<<<<<<< Updated upstream
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== Admin: kelola armada motor =====

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('motorcycles', MotorcycleController::class)->except('show');
        Route::resource('motorcycle-units', MotorcycleUnitController::class)->except('show');
=======
})
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // ===== Customer: booking motor =====
    Route::get('/bookings', [BookingController::class, 'index'])
        ->name('bookings.index');
    Route::get('/bookings/create/{motorcycleUnit}', [BookingController::class, 'create'])
        ->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])
        ->name('bookings.store');

    // ===== Customer: katalog motor =====
    Route::get('/katalog', [CatalogController::class, 'index'])
        ->name('catalog.index');
});

// ===== Admin: kelola armada motor =====
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('motorcycles', MotorcycleController::class)
            ->except('show');
        Route::resource('motorcycle-units', MotorcycleUnitController::class)
            ->except('show');
>>>>>>> Stashed changes
});

require __DIR__.'/auth.php';