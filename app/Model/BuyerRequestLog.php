<?php

namespace App\Model;

use App\Admin;
use Illuminate\Database\Eloquent\Model;

class BuyerRequestLog extends Model
{
    protected $fillable=[
        'order_id',
        'admin_id',
        'reason',
        'action_type'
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
