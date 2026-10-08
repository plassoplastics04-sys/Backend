<?php

namespace App;

use App\Model\AdminBuyerRating;
use App\Model\AdminSellerRating;
use App\Model\ProductLog;
use App\Model\QuantityUnit;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Request extends Model
{
    protected $fillable = [
        'user_id',
        'user_type',
        'request_type',
        'requested_to',
        'request_id',
        'quantity',
        'quantity_unit_id',
        'credit_option',
        'price',
        'expected_price',
        'price',
        'final_price_seller',
        'final_price_buyer',
        'paid_amount',
        'remaining_amount',
        'status',
        'request_status',
        'accepted_at',
        'in_process',
        'under_plasso',
        'delivery_initiated',
        'completed_on',
        'rejected_at',
        'rejection_reason',
        'payment_status',
        'validity',
        'latitude',
        'longitude',
        'is_assigned',
        'product_type',
        'product_code',
        'plasso_price',
        'is_sold',
        'post_status',
        'remaining_quantity',
        'reserved_quantity',
        'is_price_visible',
        'gst_tax',
        'is_seen',
        'negotiated_quantity',
        'negotiated_price',
        'sold_quantity'
        
    ];

    // public function getValidityAttribute($value)
    // {
    //     return Carbon::parse($value)->format('m/d/Y');
    // }
    public function scrapType()
    {
        return $this->belongsTo(ScrapType::class);
    }
    public function requestImages()
    {
        return $this->hasMany(RequestImage::class);
    }

    public function seller()
    {
        return $this->belongsTo(Seller::class, 'user_id', 'id');
    }
    public function quantityUnit()
    {
        return $this->belongsTo(QuantityUnit::class);
    }

    public function details()
    {
        return $this->hasOne(RequestDetail::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'user_id', 'id');
    }

    public function offlineUser()
    {
        return $this->belongsTo(offlineUser::class);
    }

    public function adminRating()
    {
        return $this->hasOne(AdminSellerRating::class);
    }

    public function adminbuyerRating()
    {
        return $this->hasOne(AdminBuyerRating::class);
    }

    public function requestProductStatusData($request, $user_id, $user_type)
    {
        $requests = \App\Request::where('user_id', $user_id)->where('user_type', $user_type);

        if ($request->order_status_type == 1) {
            $requests->where(function ($query) {
                $query->whereIn('request_status', [0, 1]);
            });
        }
        if ($request->order_status_type == 2) {
            $requests->whereIn('request_status', [2, 3, 4, 5, 6, 7, 8]);
        }
        if ($request->order_status_type == 3) {

            $requests->whereIn('request_status', [9, 10]);
        }
        if ($request->scrap_type && count($request->scrap_type)) {
            $scrapType = $request->scrap_type;
            $requests = $requests->whereHas('details', function ($q) use ($scrapType) {
                $q->whereIn('scrap_type_id', $scrapType);
            });
        }
        if ($request->from_date) {
            $requests->whereDate('created_at', '>=', Carbon::parse($request->from_date));
        }
        if ($request->to_date) {
            $requests->whereDate('created_at', '<=', Carbon::parse($request->to_date));
        }

        $requests = $requests->with('details.scrapType', 'requestImages', 'quantityUnit:id,unit_name')->latest();
        $requests = $requests->paginate(ITEM_PER_PAGE);


        /* This iteration change the date format of validity and requested_on in the farmat of 02 Feb 2021 */
        foreach ($requests as $request) {
            if ($request) {
                $request->validity =  $request->validity ? dateFormat($request->validity) : '';
            }
            $request->requested_on = dateFormat($request->created_at);
        }

        return $requests;
    }

    public function requestProductDetails($orderStatusType, $requestId, $userId, $user_type)
    {

        // dd($user_type);

        $orderDetails = \App\Request::where('user_id', $userId)->where('id', $requestId);
        if ($orderStatusType == 1) {
            $orderDetails = $orderDetails->whereIn('request_status', [0, 1]);
        }
        if ($orderStatusType == 2) {
            $orderDetails = $orderDetails->whereIn('request_status', [2, 3, 4, 5, 6, 7, 8]);
        }
        if ($orderStatusType == 3) {
            // // dd($request);
            if ($user_type == 1) {
                // dd('ad');
                $orderDetails->with('sellerRating.seller:id,name,image');
            } else if ($user_type == 2) {
                // dd('ad');

                $orderDetails->with('buyerRating.user:id,name,image');
            }
            // // dd('ad');


            $orderDetails = $orderDetails->whereIn('request_status', [9, 10]);
        }
        $orderDetails = $orderDetails->with('details.scrapType', 'details.scrapForm', 'requestImages', 'quantityUnit:id,unit_name');


        return $orderDetails->first();
    }

    // Get  Request Order On seller Market Place

    // public function getOrders($latitude, $longitude, $limit, $scrap_type = null, $scrap_form= null, $scrap_type_color = null, $type)
    // {
    //     if ($latitude && $longitude) {
    //         $orders = Order::select('*', DB::raw("6371 * acos(cos(radians(" . $latitude . "))
    //         * cos(radians(latitude)) * cos(radians(longitude) - radians(" . $longitude . "))
    //        + sin(radians(" . $latitude . ")) * sin(radians(latitude))) AS distance"))
    //             ->orderBy('distance', 'DESC')
    //             ->where('status', ACTIVE)
    //             ->where('order_status',2);                


    //         if ($scrap_type) {
    //             $orders = $orders->where('scrap_type_id', $scrap_type);
    //         }
    //         if ($scrap_type_color) {
    //             $orders = $orders->where('scrap_type_color_id', $scrap_type_color);
    //         }
    //         if ($scrap_form) {
    //             $orders = $orders->where('scrap_form_id', $scrap_form);

    //         }
    //         if ($type == 'all') {
    //             $orders = $orders->with('orderImages', 'scrapType', 'scrapForm', 'quantityUnit:id,unit_name')->paginate(ITEM_PER_PAGE);
    //         } else {
    //             $orders = $orders->with('orderImages', 'scrapType', 'scrapForm', 'quantityUnit:id,unit_name')->limit(HOME_PER_PAGE_ITEM)->get();
    //         }

    //         return $orders;
    //     }
    // }

    public function getOrders($latitude, $longitude, $limit, $scrap_type = null, $scrap_type_color = null, $scrap_form, $type)
    {
        if ($latitude && $longitude) {
            $products = \App\Request::select('*', DB::raw("6371 * acos(cos(radians(" . $latitude . "))
            * cos(radians(latitude)) * cos(radians(longitude) - radians(" . $longitude . "))
           + sin(radians(" . $latitude . ")) * sin(radians(latitude))) AS distance"))
                ->orderBy('distance', 'DESC')
                ->where('request_status', '7')
                ->where('post_status', 1)
                ->where('requested_to', 2)
                ->whereIn('user_type', [1, 3])
                ->where('request_type', 1)
                ->where('is_sold', 0)
                ->where('remaining_quantity', '>' ,0)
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
                $products = $products->with('requestImages', 'details.scrapForm', 'details.scrapType', 'quantityUnit:id,unit_name')->paginate(50);
                // $products = $products->with('requestImages', 'details.scrapForm', 'details.scrapType', 'quantityUnit:id,unit_name')->paginate(ITEM_PER_PAGE);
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

    public function buyerRating()
    {
        return $this->hasOne(RatingAndReviewBuyer::class, 'request_id');
    }

    public function sellerRating()
    {
        return $this->hasOne(RatingAndReviewSeller::class, 'request_id');
    }

    public function productLog()
    {
        return $this->hasMany(ProductLog::class)->orderBy('id', 'DESC');
    }

    public function inventoryLog()
    {
        return $this->hasMany(InventoryLog::class)->orderBy('id', 'DESC');
    }

    public function selectedUsers()
    {
        return $this->hasMany(SelectedUser::class);
    }

    // View All Product Seller 
    public function getProducts($latitude, $longitude, $limit, $scrap_type = null, $scrap_type_color = null, $scrap_form, $type, $page)
    {

        if ($latitude && $longitude) {
            $products = \App\Request::select('*', DB::raw("6371 * acos(cos(radians(" . $latitude . "))
            * cos(radians(latitude)) * cos(radians(longitude) - radians(" . $longitude . "))
           + sin(radians(" . $latitude . ")) * sin(radians(latitude))) AS distance"))
                ->orderBy('distance', 'DESC')
                // ->whereIn('request_status', [2, 3, 4, 5, 6, 7])
                ->where('post_status', 1)
                ->where('requested_to', 1)
                ->whereIn('user_type', [2, 3])
                ->where('request_type', 1)
                ->where('remaining_quantity', '>' ,0)
                ->where('is_sold', 0)

                // ->whereHas('selectedUsers', function ($query) {
                //     $query->where('user_type', 1)->where('user_id', Auth::user()->id);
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
                $products = $products->with('requestImages', 'details.scrapForm', 'details.scrapType', 'quantityUnit:id,unit_name')->paginate(50);
                // $products = $products->with('requestImages', 'details.scrapForm', 'details.scrapType', 'quantityUnit:id,unit_name')->paginate(10);
            } else {
                $products = $products->with('requestImages', 'details.scrapForm', 'details.scrapType', 'quantityUnit:id,unit_name')->limit(HOME_PER_PAGE_ITEM)->get();
            }

            $data = array();
            $totalData = 0;
            foreach ($products as $key => $product) {
                $selected = SelectedUser::where('request_id', $product->id)->get();
                if (count($selected)) {
                    $userExist = SelectedUser::where(['request_id' => $product->id, 'user_id' => Auth::user()->id])->first();
                    if (!$userExist) {
                        unset($products[$key]);
                    }
                }
                $product->validity =  $product->validity ? dateFormat($product->validity) : '';
                // $product->price = $product->quantity ? $product->quantity * $product->per_unit_price : 0;
                $product->quantity = $product->quantity ?? 0;
                $soldRequest = \App\Request::where('request_id', $product->id)->whereIn('request_status', [7, 8, 9])->first();
                if (!$soldRequest) {
                    array_push($data, $product);
                } else {
                    $totalData = $totalData + 1;
                }
            }

            return ['data' => $data, 'total' => $products->count() - $totalData];
        }
    }
}
