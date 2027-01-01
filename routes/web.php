<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\HazardReportManagementController;
use App\Http\Controllers\HazardReportController;
use App\Http\Controllers\HazardVerificationController;
use App\Http\Controllers\SupportController;

// Public support contact page
Route::get('/support', [SupportController::class, 'show'])
    ->name('support.show');

Route::post('/support', [SupportController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('support.store');

// Public homepage
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Public reverse geocoding
Route::post('/hazards/reverse-geocode', [
    HazardReportController::class,
    'reverseGeocode',
])->middleware('throttle:30,1')
    ->name('hazards.reverse-geocode');

// Public map data
Route::get('/hazards/map-data', [
    HazardReportController::class,
    'mapData',
])->middleware('throttle:60,1')
    ->name('hazards.map-data');

// Guest routes
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])
        ->name('password.request');

    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])
        ->name('password.reset');

    Route::post('/reset-password', [PasswordResetController::class, 'reset'])
        ->name('password.update');
});

// Email verification link
Route::get('/email/verify/{id}/{hash}', [
    EmailVerificationController::class,
    'verifyLink',
])->middleware(['signed', 'throttle:6,1'])
    ->name('verification.verify');

// Authenticated routes before email verification
Route::middleware('auth')->group(function () {

    Route::get('/email/verify', [
        EmailVerificationController::class,
        'notice',
    ])->name('verification.notice');

    Route::post('/email/verify-code', [
        EmailVerificationController::class,
        'verifyCode',
    ])->middleware('throttle:5,1')
        ->name('verification.code');

    Route::post('/email/verification-notification', [
        EmailVerificationController::class,
        'resend',
    ])->middleware('throttle:6,1')
        ->name('verification.resend');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

// Authenticated and email-verified routes
Route::middleware(['auth', 'verified'])->group(function () {

    // Main dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Community hazard reporting
    Route::get('/hazards/create', [HazardReportController::class, 'create'])
        ->name('hazards.create');

    Route::post('/hazards', [HazardReportController::class, 'store'])
        ->name('hazards.store');


Route::get('/my-activity', [ProfileController::class, 'activity'])
    ->name('profile.activity');


    // Community hazard verification
    Route::post(
        '/hazards/{hazard}/verifications',
        [HazardVerificationController::class, 'store']
    )->name('hazards.verifications.store');

    // Profile management
    Route::get('/profile', [ProfileController::class, 'show'])
        ->name('profile.show');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password.update');

    // Moderator dashboard
    Route::get('/moderator/dashboard', function () {
        return view('moderator.dashboard');
    })->middleware('can:access-moderator-dashboard')
        ->name('moderator.dashboard');

    // Administrator dashboard
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->middleware('can:access-admin-dashboard')
        ->name('admin.dashboard');

    // Super Administrator dashboard
    Route::get('/super-admin/dashboard', function () {
        return view('super-admin.dashboard');
    })->middleware('can:access-super-admin-dashboard')
        ->name('super-admin.dashboard');

    // User management
    Route::middleware('can:manage-roles')->group(function () {

        Route::get('/admin/users', [UserManagementController::class, 'index'])
            ->name('admin.users.index');

        Route::patch('/users/{user}/role', [RoleController::class, 'updateRole'])
            ->name('users.update-role');

        Route::patch('/admin/users/{user}/status', [
            UserManagementController::class,
            'updateAccountStatus',
        ])->name('admin.users.update-status');
    });

    // Hazard report management: Moderator and Super Admin
    Route::middleware('can:access-moderator-dashboard')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::resource(
                'hazard-reports',
                HazardReportManagementController::class
            );

            Route::post(
                '/hazard-reports/{hazardReport}/decision',
                [HazardReportManagementController::class, 'decide']
            )->name('hazard-reports.decision');
        });

    // Hazard deletion audit and restoration: Super Admin only
    Route::middleware('can:access-super-admin-dashboard')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get(
                '/hazard-report-deletion-logs',
                [HazardReportManagementController::class, 'deletionLogs']
            )->name('hazard-reports.deletion-logs');

            Route::patch(
                '/hazard-reports/{id}/restore',
                [HazardReportManagementController::class, 'restore']
            )->name('hazard-reports.restore');
        });
});
