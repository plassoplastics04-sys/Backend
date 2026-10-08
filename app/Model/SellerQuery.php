<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class SellerQuery extends Model
{
    protected $fillable=[
        'seller_id',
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
        return $this->hasMany(SellerQueryResponse::class);
    }
}
