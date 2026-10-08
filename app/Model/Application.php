<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable=[
        'application_name'
    ];


    public function log()
    {
        return $this->hasMany(ApplicationLog::class);
    }
}
