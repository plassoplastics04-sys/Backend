<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ChatSeller extends Model
{
    public function request()
    {
        return $this->belongsTo(\App\Request::class,'request_id','id');
    }

    public function seller()
    {
        return $this->hasOne(Seller::class,'id','seller_id');
    }
   
}
