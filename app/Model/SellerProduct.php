<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use App\Seller;
use Carbon\Carbon;

class SellerProduct extends Model
{
    protected $fillable = [
        'seller_id',
        'scrap_type_id',
        'scrap_form_id',
        'scrap_color',
        'application',
        'quantity',
        'remaining_quantity',
        'wash_type',
        'moisture',
        'shortage',
        'price',
        'additional_information',
        'status',
        'accepted_at',
        'rejected_at',
        'picked_on',
        'completed_on',
        'validity',
        'product_status',
        'payment_status',
        'edited_quantity',
        'latitude',
        'longitude',
        'product_type',
        'paid_amount',
        'remaining_amount',
        'quantity_unit_id',
        'supply_type',
        'condition_of_scrap',
        'expected_price',
        'in_processing'




    ];

    public function sellerProductImages()
    {
        return $this->hasMany(SellerProductImage::class);
    }

    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }
    //rating given by seller for the product
    public function rating()
    {
        return $this->hasOne(SellerRatingAndReview::class);
    }
    //rating given by admin to the seller
    public function adminRating()
    {
        return $this->hasOne(AdminSellerRating::class);
    }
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
        return $this->belongsTo(ScrapForm::class,'scrap_form_id','id');
    }

    public function quantityUnit()
    {
        return $this->belongsTo(QuantityUnit::class);
    }

    public function payment()
    {
        return $this->hasMany(SellerPaymentHistory::class)->orderBy('id','DESC');
    }
    //order issue respond by admin response
    public function response()
    {
        return $this->hasMany(AdminSellerResponse::class);
    }

    public function sellerRequestLog()
    {
        return $this->hasMany(SellerRequestLog::class)->orderBy('id','DESC');
    }
    public function getCreatedAtAttribute($date)
    {
        return dateFormat($date);
    }

    // get seller product on the basis of tyep (order status or sell product history)
    public function getProduct($sellerId, $productStatusType,$scrapForm=[], $scrapType =[], $from_date = null, $to_date = null)
    {
        $sellerProducts = $this->select('id', 'seller_id', 'scrap_type_id','scrap_form_id', 'scrap_color','condition_of_scrap','supply_type', 'quantity','price','quantity_unit_id', 'created_at')->where('seller_id', $sellerId);

        if ($productStatusType == SELLORDERSTATUS) {
            $sellerProducts = $sellerProducts->where(function ($query) {
                $query->where('status', INACTIVE)->where('product_status', config('constants.SELLERPRODUCTSTATUS.PLACED'));
                $query->orWhere('status', ACTIVE)->where(function ($q) {
                    $q->where('product_status', config('constants.SELLERPRODUCTSTATUS.ACCEPTED'));
                    $q->orWhere('product_status', config('constants.SELLERPRODUCTSTATUS.PICKED'));
                });
            });
        }
        if ($productStatusType == SELLORDERHISTORY) {
            $sellerProducts = $sellerProducts->where(function ($query) {
                $query->where('status', REJECTED)->where('product_status', config('constants.SELLERPRODUCTSTATUS.CANCELLED'));
                $query->orWhere('status', ACTIVE)->where(function ($q) {
                    $q->where('product_status', config('constants.SELLERPRODUCTSTATUS.COMPLETED'));
                });
            });
        }
        if ($scrapType) {
            $sellerProducts = $sellerProducts->whereIn('scrap_type_id', $scrapType);
        }

        if ($scrapForm) {
            $sellerProducts = $sellerProducts->whereIn('scrap_form_id', $scrapForm);
        }
        if ($from_date) {
            $sellerProducts = $sellerProducts->whereDate('created_at', '>=', Carbon::parse($from_date));
        }
        if ($to_date) {
            $sellerProducts = $sellerProducts->whereDate('created_at', '<=', Carbon::parse($to_date));
        }
        return $sellerProducts->with('sellerProductImages:id,seller_product_id,image','scrapType:id,scrap_type_name' , 'scrapForm:id,scrap_form_name','quantityUnit:id,unit_name',)->paginate(ITEM_PER_PAGE);
    }
    //This function takes two arument for the details of seller product status details(order & history)
    public function getSellerProductDetails($sellerId, $sellerProductId)
    {
        $sellerProduct = $this->where('id', $sellerProductId)
            ->where('seller_id', $sellerId)
            ->with('sellerProductImages:id,seller_product_id,image', 'scrapType:id,scrap_type_name','scrapForm:id,scrap_form_name', 'quantityUnit:id,unit_name')
            ->first();
        return $sellerProduct;
    }
}
