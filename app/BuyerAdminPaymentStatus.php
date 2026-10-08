<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BuyerAdminPaymentStatus extends Model
{
    protected $fillable = [
        'date',
        'time',
        'due_date',
        'due_amount',
        'order_picked_by_details',
        'payment_date',
        'payment_mode',
        'paid_amount',
        'bank_name',
        'remarks',
        'reference_number',
        'request_id',
        'admin_id'
    ];
}
