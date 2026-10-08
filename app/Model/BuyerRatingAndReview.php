<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use App\User;

class BuyerRatingAndReview extends Model
{
    protected $fillable = [
        'user_id',
        'order_id',
        'transaction',
        'quality_of_order',
        'delivery',
        'others',
        'review',
        'rating'
    ];

    public function user()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function getRating()
    {
        $rating =  BuyerRatingAndReview::select('id','user_id','rating','review')
            ->orderBy('rating', 'desc')
            ->with('user:id,name,image')
            ->limit(5)
            ->get();
        return $rating;
    }
}
