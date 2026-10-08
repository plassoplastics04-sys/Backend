<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class BuyerQuery extends Model
{
    protected $fillable=[
        'user_id',
        'name',
        'email',
        'mobile_no',
        'query',
        'response',
        'call_opted',
        'call_opted_time'
    ];

    public function response()
    {
        return $this->hasMany(BuyerQueryResponse::class);
    }
}
