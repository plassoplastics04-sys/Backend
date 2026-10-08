<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BuyerBadge extends Model
{
    protected $fillable=['badge_name','description','logo','rating','added_by'];

    public function getLogoAttribute($value)
    {
        $image=$value!=''?url($value):url('/admin/userprofile.png');
        return $image;
    }

    
}


