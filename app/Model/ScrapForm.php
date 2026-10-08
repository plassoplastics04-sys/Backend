<?php

namespace App\Model;

use App\ScrapFormLog;
use Illuminate\Database\Eloquent\Model;

class ScrapForm extends Model
{

    protected $fillable = ['scrap_form_name', 'application','description','image'];


    
    public function log()
    {
        return $this->hasMany(ScrapFormLog::class);
    }

}
