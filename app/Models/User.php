<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function canAccessFilament(): bool
    {
        return $this->is_active && in_array($this->role, ['super_admin', 'admin', 'it_staff', 'finance']);
    }

    public function hasRole(string $role): bool
    {
        if ($this->role === 'super_admin') {
            return true;
        }
        return $this->role === $role;
    }

    public function hasAnyRole(array $roles): bool
    {
        if ($this->role === 'super_admin') {
            return true;
        }
        return in_array($this->role, $roles);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function scopeByRole($query, string $role)
    {
        return $query->where('role', $role);
    }
}
