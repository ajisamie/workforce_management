<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasFactory;

    public function users()
    {
        return $this->hasMany('App\Models\User', 'unit_id', 'id');
    }
}
