<?php

namespace App\Model;
use App\User;

use Illuminate\Database\Eloquent\Model;

class BuyerChat extends Model
{
    public function order()
    {
        return $this->belongsTo(Order::class)->select('id','product_id','user_id','scrap_type_id','status','order_status','rejected_at','completed_on');
    }
    public function user()
    {
        return $this->hasOne(User::class,'id','user_id');
    }

}
