<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ResponseDetailImage extends Model
{
    protected $fillable=[
        'response_detail_id','image'
    ];

    public function getImageAttribute($image)
    {
        return $image?url($image):'';
    }
}
