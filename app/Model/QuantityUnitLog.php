<?php

namespace App\Model;

use App\Admin;
use Illuminate\Database\Eloquent\Model;

class QuantityUnitLog extends Model
{
    protected $fillable=[
        'old_unit_name',
        'action_type',
        'admin_id',
        'quantity_unit_id'
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function getCreatedAtAttribute($val)
    {
        return dateTimeFormat($val);
    }
}
