<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Cms extends Model
{
    protected $fillable=[
        'user_type',
        'content',
        'type'
    ];

    
}
