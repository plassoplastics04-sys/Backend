<?php

namespace App\Model;

use App\Admin;
use Illuminate\Database\Eloquent\Model;

class SellerRequestLog extends Model
{
    protected $fillable=[
        'seller_product_id',
        'admin_id',
        'reason',
        'action_type',
        'is_accepted'
    ];

    public function actionTakenBy()
    {
        return $this->belongsTo(Admin::class,'admin_id','id');
    }

    public function getCreatedAtAttribute($value)
    {
        return dateTimeFormat($value);
    }
}
