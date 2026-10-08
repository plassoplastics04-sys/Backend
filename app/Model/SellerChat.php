<?php

namespace App\Model;

use App\Seller;
use Illuminate\Database\Eloquent\Model;

class SellerChat extends Model
{
    public function sellerProduct()
    {
        return $this->belongsTo(SellerProduct::class)->select('id','seller_id','scrap_type_id','status','product_status','rejected_at','completed_on');
    }

    public function seller()
    {
        return $this->hasOne(Seller::class,'id','seller_id');
    }
}
