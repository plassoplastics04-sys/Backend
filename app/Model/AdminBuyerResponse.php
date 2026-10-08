<?php

namespace App\Model;

use App\Admin;
use Illuminate\Database\Eloquent\Model;

class AdminBuyerResponse extends Model
{
    protected $fillable=[
        'order_id',
        'response',
        'responed_by'
    ];
    public function responedBy()
    {
        return $this->belongsTo(Admin::class,'responed_by','id');
    }
    public function getCreatedAtAttribute($value)
    {
        return dateTimeFormat($value);
    }
}
