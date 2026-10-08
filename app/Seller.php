<?php

namespace App;

use App\Model\Product;
use App\Model\SellerAccountLog;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

class Seller extends Authenticatable
{
    use HasApiTokens, Notifiable;
    protected $fillable = [
        'name', 'email', 'password','company_name',
        'mobile_no','business_type','image','pan_no','gst_no',
        'status','latitude','longitude',
        'chat_id','device_token','address','pincode','user_type',
        'state','city','credit_option','account_type','is_deleted'

    ];


    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function accountLog()
    {
        return $this->hasMany(SellerAccountLog::class)->orderBy('id','DESC');
    }

    public function getImageAttribute($value)
    {
        $image=$value!=''?url($value):url('/admin/userprofile.png');
        return $image;
    }

   


}
