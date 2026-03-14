<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'image',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // --------------------------------------
    // GET USER'S EFFECTIVE ROLE LEVEL
    // --------------------------------------
    public function getRoleLevelAttribute()
    {
        // User may have multiple roles → take the *lowest* level value.
        return $this->roles->min('level') ?? 9999;
    }

    // Can this user manage another user?
    public function canManage(User $target)
    {
        return $this->role_level < $target->role_level;
    }
}
