<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\Admin\UserManagementController;

// Public homepage
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Routes available only to guests
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

});

// Routes available only to authenticated users
Route::middleware('auth')->group(function () {

    // User dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Administrator-only User Management
    Route::get('/admin/users', [UserManagementController::class, 'index'])
        ->middleware('can:manage-roles')
        ->name('admin.users.index');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Administrator-only role management
    Route::patch('/users/{user}/role', [RoleController::class, 'updateRole'])
        ->middleware('can:manage-roles')
        ->name('users.update-role');

});
