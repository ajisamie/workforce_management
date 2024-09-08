<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Requisition extends Model
{
    use HasFactory;

    public function unit()
    {
        return $this->belongsTo('App\Models\Unit', 'created_for', 'id');
    }

    public function creator()
    {
        return $this->belongsTo('App\Models\User', 'created_by', 'id');
    }

    public function confirmer()
    {
        return $this->belongsTo('App\Models\User', 'confirmed_by', 'id');
    }

    public function approver()
    {
        return $this->belongsTo('App\Models\User', 'approved_by', 'id');
    }

    public function verifier()
    {
        return $this->belongsTo('App\Models\User', 'verified_by', 'id');
    }

    public function disburser()
    {
        return $this->belongsTo('App\Models\User', 'disbursed_by', 'id');
    }

    public function items()
    {
        return $this->hasMany('App\Models\RequisitionItem', 'requisition_id', 'id');
    }

    public function documents()
    {
        return $this->hasMany('App\Models\RequisitionDocument', 'requisition_id', 'id');
    }
}
