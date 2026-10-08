<?php

namespace App\Model;

use App\User;
use Illuminate\Database\Eloquent\Model;

class AdminBuyerRating extends Model
{
    protected $fillable = [
        'user_id',
        'request_id',
        'good_price',
        'payment',
        'attitude',
        'professionalism',
        'others',
        'review',
        'rating',
        'rated_by'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
