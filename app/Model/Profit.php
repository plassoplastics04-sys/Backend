<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Profit extends Model
{
    protected $fillable = [
        'rating',
        'profit_amount',
        'status'
    ];
}
