<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    const ROLE_ADMIN = 'admin';
    const ROLE_MANAGER = 'manager';
    const ROLE_VIEWER = 'viewer';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Permission checking methods
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isManager(): bool
    {
        return $this->role === self::ROLE_MANAGER;
    }

    public function isViewer(): bool
    {
        return $this->role === self::ROLE_VIEWER;
    }

    public function can($action, $resource): bool
    {
        $permissions = [
            self::ROLE_ADMIN => [
                'products' => ['create', 'read', 'update', 'delete'],
                'suppliers' => ['create', 'read', 'update', 'delete'],
                'categories' => ['create', 'read', 'update', 'delete'],
                'transactions' => ['create', 'read', 'update', 'delete'],
                'users' => ['create', 'read', 'update', 'delete'],
                'analytics' => ['read'],
            ],
            self::ROLE_MANAGER => [
                'products' => ['create', 'read', 'update'],
                'suppliers' => ['create', 'read', 'update'],
                'categories' => ['create', 'read', 'update'],
                'transactions' => ['create', 'read'],
                'users' => ['read'],
                'analytics' => ['read'],
            ],
            self::ROLE_VIEWER => [
                'products' => ['read'],
                'suppliers' => ['read'],
                'categories' => ['read'],
                'transactions' => ['read'],
                'users' => [],
                'analytics' => ['read'],
            ],
        ];

        return isset($permissions[$this->role][$resource]) &&
               in_array($action, $permissions[$this->role][$resource]);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
