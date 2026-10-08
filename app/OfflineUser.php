<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\OfflineBuyerAccountLog;
use App\Model\PlassoCity;
use App\Model\PlassoState;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

class OfflineUser extends Authenticatable
{
    use HasApiTokens, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email','password','company_name',
        'mobile_no','business_type','image','pan_no','gst_no',
        'status','latitude','longitude',
        'chat_id','device_token','address','pincode','user_type','account_type',
        'state','city','credit_option'


        // 'plasso_state_id','plasso_city_id'

    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function state()
    {
        return $this->hasOne(PlassoState::class);
    }

    public function city()
    {
        return $this->hasOne(PlassoCity::class);
    }
    public function getImageAttribute($value)
    {
        $image=$value!=''?url($value):url('/admin/userprofile.png');
        return $image;
    }
    public function accountLog()
    {
        return $this->hasMany(OfflineBuyerAccountLog::class,'user_id','id')->orderBy('id','DESC');
    }
}
