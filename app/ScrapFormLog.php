<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ScrapFormLog extends Model
{
    //
    protected $fillable=[
        'scrap_form_id',
        'admin_id',
        'old_scrap_form_name',
        'old_description',
        'old_image',
        'action_type'
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class)->select('id','name');
    }

    public function getCreatedAtAttribute($val)
    {
        return dateTimeFormat($val);
    }
}
