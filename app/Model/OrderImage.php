<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class OrderImage extends Model
{
    protected $fillable=[
        'order_id','image'
    ];

    public function getImageAttribute($image)
    {
        return $image?url($image):'';
    }
}
