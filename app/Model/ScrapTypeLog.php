<?php

namespace App\Model;

use App\Admin;
use Illuminate\Database\Eloquent\Model;

class ScrapTypeLog extends Model
{
    protected $fillable=[
        'scrap_type_id',
        'admin_id',
        'old_scrap_type_name',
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
