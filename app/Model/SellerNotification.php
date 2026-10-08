<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class SellerNotification extends Model
{
    protected $fillable=[
        'seller_id',
        'title',
        'message'
    ];
}
