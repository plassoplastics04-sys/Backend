<?php

namespace App\Model;

use App\Seller;
use App\Admin;
use App\SelectedUser;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Product extends Model
{
    protected $fillable = [
        'seller_id',
        'seller_product_id',
        'scrap_type_id',
        'scrap_form_id',
        'scrap_color',
        'application',
        'quantity',
        'available_quantity',
        'wash_type',
        'moisture',
        'shortage',
        'price',
        'per_unit_price',
        'additional_information',
        'status',
        'accepted_at',
        'rejected_at',
        'dispatched_on',
        'completed_on',
        'validity',
        'product_status',
        'payment_status',
        'product_custom_id',
        'pqt',
        'product_type',
        'latitude',
        'longitude',
        'added_by',
        'paid_amount',
        'remaining_amount',
        'quantity_unit_id',
        'supply_type',
        'condition_of_scrap',
        'expected_price'


    ];

    public function productImages()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'added_by', 'id');
    }


    public function scrapForm()
    {
        return $this->belongsTo(ScrapForm::class);
    }

    public function scrapType()
    {
        return $this->belongsTo(ScrapType::class);
    }

    public function scrapTypeColor()
    {
        return $this->belongsTo(ScrapTypeColor::class);
    }

    public function quantityUnit()
    {
        return $this->belongsTo(QuantityUnit::class);
    }

    public function productLog()
    {
        return $this->hasMany(ProductLog::class)->orderBy('id', 'DESC');
    }
    public function getProducts($latitude, $longitude, $limit, $scrap_type = null, $scrap_type_color = null, $scrap_form, $type)
    {
        if ($latitude && $longitude) {
            $products = \App\Request::select('*', DB::raw("6371 * acos(cos(radians(" . $latitude . "))
            * cos(radians(latitude)) * cos(radians(longitude) - radians(" . $longitude . "))
           + sin(radians(" . $latitude . ")) * sin(radians(latitude))) AS distance"))
                ->orderBy('distance', 'DESC')
                // ->whereIn('request_status', [7])
                ->where('post_status', 1)
                ->where('requested_to', 2)
                ->whereIn('user_type', [1, 3])
                ->where('request_type', 1)
                ->where('is_sold', 0)
                ->where('remaining_quantity', '>' ,0)
                // ->when($this->is_sold, function ($query) {
                //     return $query->whereHas('selectedUsers', function ($query) {
                //         $query->where('user_type', 2)->where('user_id', Auth::user()->id);
                //     });
                // })
                // ->whereHas('selectedUsers', function ($query) {
                //     $query->where('user_type', 2)->where('user_id', Auth::user()->id);
                // })
                ->where(function ($query) {
                    $query->where('validity', '>=', Carbon::now());
                });

            if ($scrap_type) {
                $products = $products->where('scrap_type_id', $scrap_type);
            }
            if ($scrap_type_color) {
                $products = $products->where('scrap_type_color_id', $scrap_type_color);
            }
            if ($type == 'all') {
                $products = $products->with('requestImages', 'details.scrapForm', 'details.scrapType', 'quantityUnit:id,unit_name')->paginate(ITEM_PER_PAGE);
            } else {
                $products = $products->with('requestImages', 'details.scrapForm', 'details.scrapType', 'quantityUnit:id,unit_name')->limit(HOME_PER_PAGE_ITEM)->get();
            }


            foreach ($products as $key => $product) {
                $selected = SelectedUser::where('request_id', $product->id)->get();
                if (count($selected)) {
                    $userExist = SelectedUser::where(['request_id' => $product->id, 'user_id' => Auth::user()->id])->first();
                    if (!$userExist) {
                        unset($products[$key]);
                    }
                }
                $product->validity =  $product->validity ? dateFormat($product->validity) : '';
                $product->price = $product->available_quantity ? $product->available_quantity * $product->per_unit_price : 0;
                $product->quantity = $product->quantity ?? 0;
            }
            return $products;
        }
    }
}
