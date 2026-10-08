<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SelectedUser extends Model
{
    protected $fillable = [
        'request_id',
        'user_id',
        'user_type'
    ];
}
