<?php

namespace App\Model;

use App\Seller;
use Illuminate\Database\Eloquent\Model;

class AdminSellerRating extends Model
{
    protected $fillable=[
        'seller_id',
        'good_price',
        'request_id',
        'payment',
        'attitude',
        'professionalism',
        'others',
        'review',
        'rating',
        'rated_by'
    ];


    public function seller()
    {
        return $this->belongsTo(Seller::class,'seller_id','id');
    }
}
