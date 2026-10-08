<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ViewBuyerDeliveryDetail extends Model
{
    protected $fillable=[
        'view_buyer_delivery_step_id',        
        'step',
        'vehicle_type',
        'vechile_no',
        'vehicle_location',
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
