<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_ADMIN    = 'admin';
    public const ROLE_STAFF    = 'staff';
    public const ROLE_CUSTOMER = 'customer';

    public const ROLES = [
        'admin'    => 'Quản trị viên',
        'staff'    => 'Nhân viên',
        'customer' => 'Khách hàng',
    ];

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'phone',
        'avatar',
        'role',
        'status',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function importReceipts(): HasMany
    {
        return $this->hasMany(ImportReceipt::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }
    public function isStaff(): bool
    {
        return $this->role === self::ROLE_STAFF;
    }
    public function isCustomer(): bool
    {
        return $this->role === self::ROLE_CUSTOMER;
    }
    public function isBlocked(): bool
    {
        return $this->status === 'blocked';
    }
    /** isActive() = không bị khóa */
    public function isActive(): bool
    {
        return $this->status !== 'blocked';
    }

    /** $user->role_label : tên hiển thị của role */
    public function getRoleLabelAttribute(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }
    /** Trang chuyển tới sau khi đăng nhập, theo role */
    public function homeRoute(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => \Illuminate\Support\Facades\Route::has('admin.dashboard') ? route('admin.dashboard') : route('staff.dashboard'),
            self::ROLE_STAFF => route('staff.dashboard'),
            default          => route('home'),
        };
    }
}
