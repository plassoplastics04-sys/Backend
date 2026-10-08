<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RequestPickingStatus extends Model
{
    protected $fillable = [
        'order_seller_response_id',
        'date',
        'time',
        'order_picked_by_details',
        'location_of_scrap',
        'latitude_of_scrap',
        'longitude_of_scrap',
        'location_of_delivery',
        'latitude_of_delivery',
        'longitude_of_delivery',
        'admin_id',
        'vechicle_type',
        'vechicle_number',
        'driver_name',
        'driver_mobile_no',
        'reason'
    ];
}
