<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SellerAdminPayment extends Model
{
    protected $fillable = [
       
        'admin_id',
        'action_type',
        'remarks',
        'request_id',
        'scheduled_date',
        'scheduled_amount',
        'negotiated_price',
        'negotiated_quantity'
    ];
    public function Requests()
    {
        return $this->hasMany(\App\Request::class);
        
    }
}
