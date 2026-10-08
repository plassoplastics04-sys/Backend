<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RatingAndReviewBuyer extends Model
{
    protected $fillable=[
        'user_id',
        'request_id',
        'transaction',
        'quality_of_order',
        'delivery',
        'others',
        'review',
        'rating'
    ];


    public function user()
    {
        return $this->hasOne(user::class, 'id', 'user_id');
    }

    public function getRating()
    {
        $rating =  RatingAndReviewBuyer::select('id','user_id','rating','review')
            ->orderBy('rating', 'desc')
            ->with('user:id,name,image')
            ->limit(5)
            ->get();
        return $rating;
    }
}
