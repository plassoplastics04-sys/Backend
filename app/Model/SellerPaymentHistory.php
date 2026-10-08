<?php

namespace App\Model;

use App\Admin;
use Illuminate\Database\Eloquent\Model;

class SellerPaymentHistory extends Model
{
    protected $fillable=[
        'seller_product_id',
        'amount',
        'payment_date',
        'payment_method',
        'transaction_id',
        'accepted_by',
        'sold_by', 'receiver_bank_name',
        'receiver_account_holder_name',
        'receiver_account_number',
        'receiver_bank_ifsc',
        'payer_bank_name',
        'payer_account_holder_name',
        'payer_account_number',
        'payer_bank_ifsc',
        'billing_address',
        'shipping_address'
    ];


    public function paymentRecievedBy()
    {
        return $this->belongsTo(Admin::class,'accepted_by','id');
    }
    public function getCreatedAtAttribute($value)
    {
        return dateTimeFormat($value);
    }
}
