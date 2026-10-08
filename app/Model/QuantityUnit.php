<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class QuantityUnit extends Model
{
    protected $fillable=['unit_name'];

    public function log()
    {
        return $this->hasMany(QuantityUnitLog::class);
    }
}
