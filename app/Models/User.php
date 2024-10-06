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

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function authorizeRoles($roles)
    {
        if (is_array($roles))
        {
            return $this->hasAnyRole($roles) || abort(401, 'This action is unauthorized.');
        }
        return $this->hasRole($roles) || abort(401, 'This action is unauthorized.');
    }

    public function hasAnyRole($roles)
    {
        return null !== $this->roles()->whereIn('name', $roles)->first();
    }

    public function isInUnit($unit)
    {
        return null !== $this->units()->whereIn('name', $unit)->first();
    }

    public function isInUnitId($unit)
    {
        return null !== $this->units()->whereIn('unit_id', $unit)->first();
    }

    public function hasRole($role)
    {
        return null !== $this->roles()->where('name', $role)->first();
    }

    public function hasUnitRole($role)
    {
        return null !== $this->unit_roles()->where('name', $role)->first();
    }

    public function roles()
    {
        return $this->belongsToMany('App\Models\Role', 'role_users')->withPivot('user_id', 'role_id');
    }

    public function units()
    {
        return $this->belongsToMany('App\Models\Unit', 'user_units')->withPivot('user_id', 'unit_id', 'unit_role_id');
    }

    public function unit_roles()
    {
        return $this->belongsToMany('App\Models\UnitRole', 'user_units', 'user_id', 'unit_role_id')->withPivot('user_id', 'unit_id', 'unit_role_id');
    }

    public function attendances()
    {
        return $this->hasMany('App\Models\Attendance', 'user_id', 'id');
    }
}
