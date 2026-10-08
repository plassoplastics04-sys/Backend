<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    
    public function accesses()
    {
        return $this->belongsToMany(Access::class, 'module_accesses');
    }
}
