<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ViewBuyerDeliveryStep extends Model
{
    protected $fillable=[
        'request_id',
        'admin_id',
        'step',
        'type'
    ];
}
