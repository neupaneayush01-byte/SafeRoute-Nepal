<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Super Admin and Admin can manage permitted roles.
        Gate::define('manage-roles', function ($user) {
            return $user->isSuperAdmin() || $user->hasRole('admin');
        });

        // Moderator and Super Admin can access the Moderator Dashboard.
        Gate::define('access-moderator-dashboard', function ($user) {
            return $user->isSuperAdmin() || $user->hasRole('moderator');
        });

        // Admin and Super Admin can access the Admin Dashboard.
        Gate::define('access-admin-dashboard', function ($user) {
            return $user->isSuperAdmin() || $user->hasRole('admin');
        });

        // Only the Super Admin can access the Super Admin Dashboard.
        Gate::define('access-super-admin-dashboard', function ($user) {
            return $user->isSuperAdmin();
        });
    }
}