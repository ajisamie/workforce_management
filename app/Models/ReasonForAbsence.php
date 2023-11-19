<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReasonForAbsence extends Model
{
    use HasFactory;

    protected $table='reasons_for_absence';

    public function attendances()
    {
        return $this->hasMany('App\Models\Attendance', 'reason_for_absence_id', 'id');
    }
}
