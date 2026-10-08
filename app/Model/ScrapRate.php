<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ScrapRate extends Model
{
    protected $fillable=[
        'scrap_type_id','application','plasso_rate','international_rate','unit'
    ];

    public function scrapType()
    {
        return $this->belongsTo(ScrapType::class);
    }

    public function unit()
    {
        return $this->belongsTo(QuantityUnit::class,'unit','id');
    }

    public function log()
    {
        return $this->hasMany(ScrapRateLog::class);
    }
}
