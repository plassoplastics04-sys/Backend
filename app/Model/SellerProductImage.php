<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class SellerProductImage extends Model
{
    protected $fillable = [
        'seller_product_id',
        'image'
    ];

    public function getImageAttribute($value)
    {
        return url($value);
    }
}
