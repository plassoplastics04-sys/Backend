<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RequestLog extends Model
{
    protected $fillable = [
        'request_id',
        'admin_id',
        'action_type',
        'reason',
        'is_accepted'
    ];

    public function sellerAdminPayment()
    {
        return $this->hasMany(AdminBuyerPayment::class, 'request_id', 'request_id');
    }

    public function sellerAdminDelivery()
    {
        return $this->hasMany(SellerAdminDelivery::class, 'request_id', 'request_id');
    }

    public function POStatus()
    {
        return $this->hasOne(SellerAdminPo::class, 'request_id', 'request_id');
    }

    public function sellerAdminPickup()
    {
        return $this->hasOne(SellerAdminPickup::class, 'request_id', 'request_id');
    }

    public function buyerDispatchStepsData()
    {
        return $this->hasOne(BuyerDispatchStep::class, 'request_id', 'request_id');
    }

    public function paymentStatus()
    {
        return $this->hasMany(BuyerAdminPaymentStatus::class, 'request_id', 'request_id');
    }

    public function sellerpaymentStatus()
    {
        return $this->hasMany(SellerAdminPaymentStatus::class, 'request_id', 'request_id');
    }

    public function requestData()
    {
        return $this->belongsTo('App\Request', 'request_id', 'id');
    }
    public function requestdetailData()
    {
        return $this->belongsTo(RequestDetail::class, 'request_id', 'request_id');
    }
   
}
