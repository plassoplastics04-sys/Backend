<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BuyerDispatchDetail extends Model
{
    protected $fillable=[
        'buyer_dispatch_step_id',        
        'step',
        'vehicle_type',
        'vechile_no',
        'driver_name',
        'driver_mobile_no',
        'date',
        'time',
        'reason',
        'vehicle_location',
        'exp_complete_date',
        'exp_complete_time'
       
    ];
}
