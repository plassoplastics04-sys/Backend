<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use App\Model\ScrapType;

class ScrapTypeColor extends Model
{
    protected $fillable=[
        'scrap_type_id',
        'color_name',
        'color_code'
    ];

    public function scrapType()
    {
        return $this->belongsTo(scrapType::class,'scrap_type_id','id');
    }
}
