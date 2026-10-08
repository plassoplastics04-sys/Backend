<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SellerAdminDelivery extends Model
{
    protected $fillable=[
        'scheduled_date',
        'admin_id',
        'scheduled_time',
        'remarks',
        'delivery_step',
        'request_id'
    ];
}
