<?php

namespace App;

use App\Admin;
use Illuminate\Database\Eloquent\Model;

class OfflineSellerAccountLog extends Model
{
    protected $fillable=[
        'seller_id',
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
