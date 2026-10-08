<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ScrapTypeImage extends Model
{
    protected $fillable=[
        'scrap_type_id','image'
    ];

    public function getImageAttribute($value)
    {
        return $value?url($value):'';
    }
}
