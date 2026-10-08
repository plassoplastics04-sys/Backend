<?php

namespace App\Model;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Advertisement extends Model
{
    protected $fillable=[
        'title',
        'description',
        'user_type',       
        'file',
        'file_type',
        'start_date',
        'end_date',
        'status'
    ];

    public function getFileAttribute($value)
    {
        return url($value);
    }
    
    public function getCreatedAtAttribute($value)
    {
        return date(DATE_FORMAT, strtotime($value));
    }
    public function getStartDateAttribute($value)
    {
        return date(DATE_FORMAT, strtotime($value));
    }
    public function getEndDateAttribute($value)
    {
        return date(DATE_FORMAT, strtotime($value));
    }
}
