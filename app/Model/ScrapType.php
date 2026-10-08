<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ScrapType extends Model
{
    protected $fillable = ['scrap_type_name', 'application','description','image'];


    public function scrapTypeColor()
    {
        return $this->hasMany(ScrapTypeColor::class);
    }

    public function scrapTypeImage()
    {
        return $this->hasMany(ScrapTypeImage::class);
    }

    public function log()
    {
        return $this->hasMany(ScrapTypeLog::class);
    }
}
