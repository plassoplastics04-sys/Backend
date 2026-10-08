<?php

namespace App\Model;

use App\Admin;
use Illuminate\Database\Eloquent\Model;

class ApplicationLog extends Model
{
    protected $fillable=[
        'application_id',
        'admin_id',
        'old_application_name',
        'action_type'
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
