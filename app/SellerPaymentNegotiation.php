<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SellerPaymentNegotiation extends Model
{
    protected $fillable = [
        'seller_id',
        'admin_id',
        'action_type',
        'remarks',
        'order_seller_response_id',
        'scheduled_date',
        'scheduled_amount'
    ];
    public function OrderSellerResponse()
    {
        return $this->hasMany(OrderSellerResponse::class);
    }
}
