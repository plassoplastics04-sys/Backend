<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AdminBuyerPo extends Model
{
    protected $fillable = [
        'request_id',
        'admin_id',
        'po_number',
        'po_date',
        'is_accepted'
    ];
}
