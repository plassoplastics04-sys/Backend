<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use App\Admin;
class BuyerQueryResponse extends Model
{
    protected $fillable =[
        'response',
        'responed_by',
        'buyer_query_id'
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
