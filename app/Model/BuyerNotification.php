<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class BuyerNotification extends Model
{
    protected $fillable=[
        'user_id',
        'title',
        'message'
    ];
}
