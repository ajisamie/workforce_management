<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasFactory;

    public function users()
    {
        return $this->belongsToMany('App\Models\User', 'user_units')->withPivot('user_id', 'unit_id', 'unit_role_id');
    }

    public function attendances()
    {
        return $this->hasMany('App\Models\Attendance', 'unit_id', 'id');
    }
}
