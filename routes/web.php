<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArtisanProfileController;
use App\Http\Controllers\ArtisanDiscoveryController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Customer-facing artisan discovery routes
Route::get('/artisans', [ArtisanDiscoveryController::class, 'index'])->name('artisans.index');
Route::get('/artisans/{artisan}', [ArtisanDiscoveryController::class, 'show'])->name('artisans.show');
Route::get('/search', [ArtisanDiscoveryController::class, 'search'])->name('artisans.search');
Route::get('/skills/{skillSlug}', [ArtisanDiscoveryController::class, 'bySkill'])->name('artisans.by-skill');
Route::get('/locations/{location}', [ArtisanDiscoveryController::class, 'byLocation'])->name('artisans.by-location');

// Customer routes (require authentication and customer role)
Route::middleware(['auth', 'role:customer'])->name('customer.')->prefix('customer')->group(function () {
    Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('dashboard');
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings');
});

// Booking routes (require authentication)
Route::middleware(['auth'])->name('bookings.')->prefix('bookings')->group(function () {
    Route::get('/', [BookingController::class, 'index'])->name('index');
    Route::post('/', [BookingController::class, 'store'])->name('store');
    Route::get('/{booking}', [BookingController::class, 'show'])->name('show');
    Route::post('/{booking}/cancel', [BookingController::class, 'cancel'])->name('cancel');
    Route::post('/{booking}/review', [BookingController::class, 'addReview'])->name('review');
    Route::get('/artisan/{artisanId}/calendar', [BookingController::class, 'calendar'])->name('calendar');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'artisan') {
        if ($user->artisan && $user->artisan->status === 'approved') {
            return redirect()->route('artisan.dashboard');
        } else {
            return redirect()->route('artisan.registration');
        }
    } elseif ($user->role === 'customer') {
        return redirect()->route('customer.dashboard');
    }
    
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin routes
Route::middleware(['auth', 'role:admin'])->name('admin.')->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/pending-artisans', [AdminController::class, 'pendingArtisans'])->name('pending-artisans');
    Route::get('/artisans', [AdminController::class, 'allArtisans'])->name('artisans');
    Route::get('/artisan/{artisan}', [AdminController::class, 'showArtisan'])->name('artisan.show');
    Route::post('/artisan/{artisan}/approve', [AdminController::class, 'approveArtisan'])->name('artisan.approve');
    Route::post('/artisan/{artisan}/reject', [AdminController::class, 'rejectArtisan'])->name('artisan.reject');
    Route::delete('/artisan/{artisan}', [AdminController::class, 'deleteArtisan'])->name('artisan.delete');
    Route::get('/artisan/{artisan}/edit', [AdminController::class, 'editArtisan'])->name('artisan.edit');
    Route::put('/artisan/{artisan}', [AdminController::class, 'updateArtisan'])->name('artisan.update');
    Route::get('/customers', [AdminController::class, 'customers'])->name('customers');
    Route::delete('/customer/{user}', [AdminController::class, 'deleteCustomer'])->name('customer.delete');
    Route::get('/customer/{user}/edit', [AdminController::class, 'editCustomer'])->name('customer.edit');
    Route::put('/customer/{user}', [AdminController::class, 'updateCustomer'])->name('customer.update');
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
});

Route::middleware(['auth'])->name('artisan.')->prefix('artisan')->group(function () {
    Route::get('/registration', [ArtisanProfileController::class, 'create'])->name('registration');

    Route::post('/profile', [ArtisanProfileController::class, 'store'])->name('profile.store');
    Route::get('/profile', [ArtisanProfileController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [ArtisanProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ArtisanProfileController::class, 'update'])->name('profile.update');
    Route::get('/dashboard', function () {
        return view('artisan.dashboard');
    })->name('dashboard');
    Route::get('/skills', [ArtisanProfileController::class, 'skills'])->name('skills');
    Route::post('/skills', [ArtisanProfileController::class, 'storeSkills'])->name('skills.store');
    Route::get('/bookings', [BookingController::class, 'artisanIndex'])->name('bookings');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
