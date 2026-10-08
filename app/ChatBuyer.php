<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ChatBuyer extends Model
{
    public function request()
    {
        return $this->belongsTo(\App\Request::class,'request_id','id');
    }

    public function user()
    {
        return $this->hasOne(User::class,'id','user_id');
    }
   
}
