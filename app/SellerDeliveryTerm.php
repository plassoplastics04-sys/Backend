<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SellerDeliveryTerm extends Model
{
    protected $fillable=[
        'scheduled_date',
        'admin_id',
        'scheduled_amount',
        'remarks',
        'delivery_step',
        'order_seller_response_id'
    ];
}
