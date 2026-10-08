<?php

namespace App;

use App\Model\OrderSellerResponse;
use Illuminate\Database\Eloquent\Model;

class OrderSellerRequestLog extends Model
{


    protected $fillable = [
        'seller_id',
        'admin_id',
        'action_type',
        'reason',
        'order_seller_response_id'
    ];
    //
    public function OrderSellerResponse()
    {
        return $this->hasMany(OrderSellerResponse::class);
    }
}
