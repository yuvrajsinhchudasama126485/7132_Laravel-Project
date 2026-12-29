<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComplaintCategoryController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\ComplaintResponseController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Redirect root URL based on authentication state
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Guest authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// Authenticated application routes (Admin + Staff)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin-only routes registered BEFORE wildcard {id} routes
    Route::middleware('role:admin')->group(function () {
        // Export complaints CSV report
        Route::get('complaints/export', [ComplaintController::class, 'export'])
            ->name('complaints.export');

        // Manage system users & roles (Admin only)
        Route::resource('users', UserController::class)->except(['show']);

        // Destructive actions (Admin only)
        Route::delete('customers/{customer}', [CustomerController::class, 'destroy'])
            ->name('customers.destroy');
        Route::delete('complaints/{complaint}', [ComplaintController::class, 'destroy'])
            ->name('complaints.destroy');
        Route::delete('responses/{response}', [ComplaintResponseController::class, 'destroy'])
            ->name('responses.destroy');

        // Category management (Admin only)
        Route::resource('categories', ComplaintCategoryController::class)
            ->except(['index', 'show']);
    });

    // Customers CRUD (create/read/update for both roles)
    Route::resource('customers', CustomerController::class)->except(['destroy']);

    // Complaints CRUD (create/read/update for both roles; Rejected status & delete are Admin-only)
    Route::resource('complaints', ComplaintController::class)->except(['destroy']);

    // Categories (view-only for Staff)
    Route::get('/categories', [ComplaintCategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/{category}', [ComplaintCategoryController::class, 'show'])
        ->whereNumber('category')
        ->name('categories.show');

    // Responses CRUD (create/read/update for both roles)
    Route::resource('responses', ComplaintResponseController::class)->except(['destroy']);
});
