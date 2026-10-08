<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\User;
class BuyerAllotedBadge extends Model
{
    protected $fillable = [
        'user_id', 'buyer_badge_id', 'alloted_by'
    ];


    public function buyer()
    {
        return $this->hasOne(User::class,'id','user_id');
    }

    public function badge()
    {
        return $this->hasOne(BuyerBadge::class,'id','buyer_badge_id');
    }
}
