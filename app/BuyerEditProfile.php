<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BuyerEditProfile extends Model
{
    protected $fillable=[
        'image',
        'name',
        'email',
        'pan_no',
        'gst_no',
        'company_name',
        'mobile_no',
        'user_id',
        'action_taken_by'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function actionTakenBy()
    {
        return $this->belongsTo(Admin::class,'action_taken_by','id');
    }
}
