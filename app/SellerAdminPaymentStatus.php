<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SellerAdminPaymentStatus extends Model
{
    protected $fillable = [
        'date', 'time', 'due_date', 'due_amount', 'order_picked_by_details', 'payment_date', 'payment_mode', 'paid_amount', 'bank_name', 'remarks', 'request_id', 'admin_id', 'reference_number'
    ];
}
