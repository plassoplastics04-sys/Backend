<?php

namespace App;

use App\Model\AdminSellerResponse;
use App\Model\Application;
use App\Model\QuantityUnit;
use App\Model\ScrapForm;
use App\Model\ScrapType;
use App\Model\ScrapTypeColor;
use Illuminate\Database\Eloquent\Model;

class RequestDetail extends Model
{
    protected $fillable = [
        'request_id',
        'scrap_color',
        'scrap_type_id',
        'scrap_form_id',
        'supply_type',
        'wash_type',
        'moisture',
        'shortage',
        'application',
        'additional_information',
        'latitude',
        'longitude',
        'state',
        'city',
        'address',
        'pincode'
    ];
    public function scrapType()
    {
        return $this->belongsTo(ScrapType::class);
    }

   
    public function scrapTypeColor()
    {
        return $this->belongsTo(ScrapTypeColor::class);
    }

    public function scrapForm()
    {
        return $this->belongsTo(ScrapForm::class, 'scrap_form_id', 'id');
    }  

    public function payment()
    {
        return $this->hasMany(SellerPaymentHistory::class)->orderBy('id', 'DESC');
        
    }
    //order issue respond by admin response
    public function response()
    {
        return $this->hasMany(AdminSellerResponse::class);
    }

    public function getCreatedAtAttribute($date)
    {
        return dateFormat($date);
    }
}
