<?php

use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Dashboard\AdminDashboardController;
use App\Http\Controllers\Api\Dashboard\OwnerDashboardController;
use App\Http\Controllers\Api\Dashboard\UserDashboardController;
use App\Http\Controllers\Api\Resources\VenueController;
use App\Http\Controllers\Api\Resources\EventController;
use App\Http\Controllers\Api\Resources\BookingController;
use App\Http\Controllers\Api\Resources\GameController;
use Illuminate\Support\Facades\Route;

/**
 * ============================================
 * PUBLIC ROUTES (No authentication required)
 * ============================================
 */

// Authentication routes
Route::post('/auth/register', [AuthController::class, 'register']);
// Route::post('/auth/send-otp', [AuthController::class, 'sendOTP']);
Route::post('/auth/verify-otp', [AuthController::class, 'verifyOTP']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Public pages - Venues (Read-only)
Route::get('/venues', [VenueController::class, 'index']);
Route::get('/venues/{id}', [VenueController::class, 'show']);

// Public pages - Events (Read-only)
Route::get('/events', [EventController::class, 'index']);
Route::get('/events/{id}', [EventController::class, 'show']);

// Public pages - Games (Read-only)
Route::get('/games', [GameController::class, 'index']);
Route::get('/games/{id}', [GameController::class, 'show']);

/**
 * ============================================
 * PROTECTED ROUTES (Authentication required)
 * ============================================
 */

Route::middleware(['auth:sanctum'])->group(function () {
    // Auth endpoints
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/complete-profile', [AuthController::class, 'completeProfile']);

    /**
     * ========== ADMIN ROUTES ==========
     * Only accessible by admin users
     */
    Route::middleware('admin')->group(function () {
        Route::prefix('/admin')->name('admin.')->group(function () {
            // Admin Dashboard
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
            
            // User Management
            Route::get('/users', [AdminDashboardController::class, 'users'])->name('users');
            Route::get('/users/{id}', [AdminDashboardController::class, 'userDetail'])->name('users.show');
            Route::put('/users/{id}/role', [AdminDashboardController::class, 'updateUserRole'])->name('users.update-role');
            
            // Venue Management
            Route::get('/venues', [AdminDashboardController::class, 'venues'])->name('venues');
            Route::post('/venues', [VenueController::class, 'store'])->name('venues.store');
            Route::put('/venues/{id}', [VenueController::class, 'update'])->name('venues.update');
            Route::delete('/venues/{id}', [VenueController::class, 'destroy'])->name('venues.destroy');
            
            // Booking Management
            Route::get('/bookings', [AdminDashboardController::class, 'bookings'])->name('bookings');
            Route::post('/bookings/{id}/confirm', [BookingController::class, 'confirm'])->name('bookings.confirm');
            Route::post('/bookings/{id}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
            Route::delete('/bookings/{id}', [BookingController::class, 'destroy'])->name('bookings.destroy');
            
            // Event Management
            Route::post('/events', [EventController::class, 'store'])->name('events.store');
            Route::put('/events/{id}', [EventController::class, 'update'])->name('events.update');
            Route::delete('/events/{id}', [EventController::class, 'destroy'])->name('events.destroy');
            
            // Game Management
            Route::post('/games', [GameController::class, 'store'])->name('games.store');
            Route::put('/games/{id}', [GameController::class, 'update'])->name('games.update');
            Route::delete('/games/{id}', [GameController::class, 'destroy'])->name('games.destroy');
        });
    });

    /**
     * ========== OWNER ROUTES ==========
     * Only accessible by property owners
     */
    Route::middleware('owner')->group(function () {
        Route::prefix('/owner')->name('owner.')->group(function () {
            // Owner Dashboard
            Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');
            
            // Owner's Venues
            Route::get('/venues', [OwnerDashboardController::class, 'venues'])->name('venues');
            Route::post('/venues', [VenueController::class, 'store'])->name('venues.store');
            Route::put('/venues/{id}', [VenueController::class, 'update'])->name('venues.update');
            Route::delete('/venues/{id}', [VenueController::class, 'destroy'])->name('venues.destroy');
            
            // Owner's Bookings (for their venues)
            Route::get('/bookings', [OwnerDashboardController::class, 'bookings'])->name('bookings');
            Route::post('/bookings/{id}/confirm', [BookingController::class, 'confirm'])->name('bookings.confirm');
            Route::post('/bookings/{id}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
        });
    });

    /**
     * ========== USER ROUTES ==========
     * Only accessible by regular users
     */
    Route::middleware('user')->group(function () {
        Route::prefix('/user')->name('user.')->group(function () {
            // User Dashboard
            Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
            
            // User's Bookings
            Route::get('/bookings', [UserDashboardController::class, 'bookings'])->name('bookings');
            Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
            Route::get('/bookings/{id}', [BookingController::class, 'show'])->name('bookings.show');
            Route::put('/bookings/{id}', [BookingController::class, 'update'])->name('bookings.update');
            Route::post('/bookings/{id}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
            
            // User's Events
            Route::get('/events', [UserDashboardController::class, 'events'])->name('events');
            Route::post('/events', [EventController::class, 'store'])->name('events.store');
            Route::put('/events/{id}', [EventController::class, 'update'])->name('events.update');
            Route::delete('/events/{id}', [EventController::class, 'destroy'])->name('events.destroy');
            
            // User's Games
            Route::get('/games', [UserDashboardController::class, 'games'])->name('games');
            Route::post('/games', [GameController::class, 'store'])->name('games.store');
            Route::put('/games/{id}', [GameController::class, 'update'])->name('games.update');
            Route::delete('/games/{id}', [GameController::class, 'destroy'])->name('games.destroy');
        });
    });

    /**
     * ========== AUTHENTICATED USER ROUTES ==========
     * Available to all authenticated users
     */
    
    // Create Event (any authenticated user)
    Route::post('/events', [EventController::class, 'store']);
    Route::post('/events/{id}/join', [EventController::class, 'join']);
    Route::post('/events/{id}/leave', [EventController::class, 'leave']);
    Route::get('/my-events', [EventController::class, 'myEvents']);

    // Create/Join Games (any authenticated user)
    Route::post('/games', [GameController::class, 'store']);
    Route::post('/games/{id}/join', [GameController::class, 'join']);
    Route::post('/games/{id}/leave', [GameController::class, 'leave']);
    Route::get('/my-games', [GameController::class, 'myGames']);
    
    // Create Bookings (any authenticated user)
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::get('/bookings/{id}', [BookingController::class, 'show']);
    Route::put('/bookings/{id}', [BookingController::class, 'update']);
    Route::post('/bookings/{id}/cancel', [BookingController::class, 'cancel']);
    
    // My Venues (only for owners)
    Route::get('/my-venues', [VenueController::class, 'myVenues']);
});
