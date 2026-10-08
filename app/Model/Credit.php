<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Credit extends Model
{
    protected $fillable=[
        'rating',
        'credit_amount',
        'status'
    ];
}
