<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class OrderSellerResponseImage extends Model
{
    protected $fillable=[
        'order_seller_response_id','image'
    ];

    public function getImageAttribute($image)
    {
        return $image?url($image):'';
    }
}
