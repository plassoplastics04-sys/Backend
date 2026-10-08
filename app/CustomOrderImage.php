<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CustomOrderImage extends Model
{
    protected $fillable=[
        'buyer_custom_request_id','image'
    ];

    public function getImageAttribute($image)
    {
        return $image?url($image):'';
    }
}
