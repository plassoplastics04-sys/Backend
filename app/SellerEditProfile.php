<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SellerEditProfile extends Model
{
    protected $fillable=[
        'image',
        'name',
        'email',
        'pan_no',
        'gst_no',
        'company_name',
        'mobile_no',
        'seller_id',
        'action_taken_by'
    ];


    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }
    public function actionTakenBy()
    {
        return $this->belongsTo(Admin::class,'action_taken_by','id');
    }
}
