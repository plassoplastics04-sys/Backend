<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RequestImage extends Model
{
    protected $fillable = [
        'request_id',
        'image'
    ];

    public function getImageAttribute($value)
    {
        return url($value);
    }
}
