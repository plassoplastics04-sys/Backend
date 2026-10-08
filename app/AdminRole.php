<?php

namespace App;

use App\Model\Module;
use Illuminate\Database\Eloquent\Model;

class AdminRole extends Model
{
    protected $fillable = ['role_name','status'];

   
    public function modules()
    {
        return $this->belongsToMany(Module::class, 'module_accesses');
    }
}
