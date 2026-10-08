<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SellerAllotedBadge extends Model
{
    protected $fillable = [
        'seller_id', 'seller_badge_id', 'alloted_by'
    ];


    public function seller()
    {
        return $this->hasOne(Seller::class,'id','seller_id');
    }

    public function badge()
    {
        return $this->hasOne(SellerBadge::class,'id','seller_badge_id');
    }
}
