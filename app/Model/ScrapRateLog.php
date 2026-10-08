<?php

namespace App\Model;

use App\Admin;
use Illuminate\Database\Eloquent\Model;

class ScrapRateLog extends Model
{
    protected $fillable=[
        'scrap_rate_id',
        'admin_id',
        'old_unit_id',
        'old_scrap_type_id',
        'old_application',
        'old_plasso_rate',
        'old_international_rate',
        'action_type'
    ];
    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
    public function scrapType()
    {
        return $this->belongsTo(ScrapType::class,'old_scrap_type_id');
    }

    public function unit()
    {
        return $this->belongsTo(QuantityUnit::class,'old_unit_id','id');
    }


    public function getCreatedAtAttribute($val)
    {
        return dateTimeFormat($val);
    }
}
