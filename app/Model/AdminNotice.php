<?php

namespace App\Model;

use App\Admin;
use Illuminate\Database\Eloquent\Model;

class AdminNotice extends Model
{
    protected $fillable = [
        'notice',
        'assigned_to',
        'assigned_by',
        'assigned_type'
    ];

    public function assignedTo()
    {
        return $this->hasOne(Admin::class, 'id', 'assigned_to');
    }
    public function assignedBy()
    {
        return $this->hasOne(Admin::class, 'id', 'assigned_by');
    }
}
