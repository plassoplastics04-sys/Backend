<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable=[
        'question',
        'answer',
        'user_type'
    ];
    public function getUpdatedAtAttribute($value)
    {
        return $value?dateFormat($value):'';
    }

    
}
