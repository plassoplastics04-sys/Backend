<?php

namespace App\Model;

use App\Seller;
use Illuminate\Database\Eloquent\Model;

class OrderSellerResponse extends Model
{
    protected $fillable = ['order_id', 'price', 'negotiated_price', 'latitude', 'longitude', 'seller_id', 'seller_type', 'address', 'quantity', 'is_seller_assigned'];

    public function sellerDetails()
    {
        return $this->hasOne(Seller::class, 'id', 'seller_id');
    }

    public function order()
    {

        return $this->hasMany(Order::class,'id','order_id');
    }
    public function responseOrder()
    {

        return $this->hasOne(Order::class,'id','order_id');
    }
    
    public function getCreatedAtAttribute($date)
    {
        return dateFormat($date);
    }
}
