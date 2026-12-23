<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Department;
use Laravel\Sanctum\HasApiTokens;


#[Fillable([
    'name',
    'username',
    'email',
    'password',
    'department_id',
    'status',
])]

#[Hidden([
    'password',
    'remember_token',
])]

class User extends Authenticatable
{
    /**
     * @use HasFactory<UserFactory>
     */
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * Department relationship.
     */
    public function department()
    {
        return $this->belongsTo(
            Department::class,
            'department_id'
        );
    }

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => 'boolean',
        ];
    }
}
