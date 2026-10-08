<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BuyerDispatchStep extends Model
{
    protected $fillable=[
        'request_id',
        'admin_id',
        'step',
        'type'
    ];

    public function buyerDispatchDetailsData()
    {
        return $this->hasMany(BuyerDispatchDetail::class, 'buyer_dispatch_step_id', 'id');
    }
}
