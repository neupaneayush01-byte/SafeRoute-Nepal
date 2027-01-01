<?php

namespace App\Models;

use App\Notifications\SafeRouteEmailVerificationNotification;
use App\Notifications\SafeRoutePasswordResetNotification;
use Illuminate\Auth\MustVerifyEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail as MustVerifyEmailContract;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'phone', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmailContract
{
    public ?string $verification_url = null;

    public ?string $verification_code = null;

    use HasFactory, Notifiable, MustVerifyEmail;

    public function isSuperAdmin(): bool
    {
        return strtolower(trim($this->email)) === 'neupaneayush01@gmail.com';
    }

    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new SafeRoutePasswordResetNotification($token));
    }

    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new SafeRouteEmailVerificationNotification(
            $this->verification_url,
            $this->verification_code
        ));
    }

    public function hazardVerifications(): HasMany
    {
        return $this->hasMany(HazardVerification::class);
    }

    public function hazardReportDeletionLogs(): HasMany
    {
        return $this->hasMany(
            HazardReportDeletionLog::class,
            'deleted_by'
        );
    }

    public function hazardReports(): HasMany
    {
        return $this->hasMany(HazardReport::class);
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'email_verification_expires_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }
}
