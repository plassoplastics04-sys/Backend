<?php

namespace App\Model;

use App\Admin;
use Illuminate\Database\Eloquent\Model;

class AdminSellerResponse extends Model
{
    protected $fillable=[
        'seller_product_id',
        'response',
        'responed_by'
    ];
    public function responedBy()
    {
        return $this->belongsTo(Admin::class,'responed_by','id');
    }
    public function getCreatedAtAttribute($value)
    {
        return dateTimeFormat($value);
    }
}
