<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserManagementController;

// Public homepage
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Common map dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'show'])
        ->name('profile.show');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password.update');

    // Moderator Dashboard
    Route::get('/moderator/dashboard', function () {
        return view('moderator.dashboard');
    })
        ->middleware('can:access-moderator-dashboard')
        ->name('moderator.dashboard');

    // Administrator Dashboard
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })
        ->middleware('can:access-admin-dashboard')
        ->name('admin.dashboard');

    // Super Administrator Dashboard
    Route::get('/super-admin/dashboard', function () {
        return view('super-admin.dashboard');
    })
        ->middleware('can:access-super-admin-dashboard')
        ->name('super-admin.dashboard');

    // User Management
    Route::middleware('can:manage-roles')->group(function () {

        Route::get('/admin/users', [UserManagementController::class, 'index'])
            ->name('admin.users.index');

        Route::patch('/users/{user}/role', [RoleController::class, 'updateRole'])
            ->name('users.update-role');

        Route::patch('/admin/users/{user}/status', [
            UserManagementController::class,
            'updateAccountStatus'
        ])->name('admin.users.update-status');

    });

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
