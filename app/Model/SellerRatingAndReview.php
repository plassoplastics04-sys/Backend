<?php

namespace App\Model;

use App\Seller;
use Illuminate\Database\Eloquent\Model;

class SellerRatingAndReview extends Model
{
    protected $fillable=[
        'seller_id',
        'seller_product_id',
        'transaction',
        'quality_of_order',
        'delivery',
        'others',
        'review',
        'rating'
    ];


    public function seller()
    {
        return $this->hasOne(Seller::class, 'id', 'seller_id');
    }

    public function getRating()
    {
        $rating =  SellerRatingAndReview::select('id','seller_id','rating','review')
            ->orderBy('rating', 'desc')
            ->with('seller:id,name,image')
            ->limit(5)
            ->get();
        return $rating;
    }
}
