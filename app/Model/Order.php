<?php

namespace App\Model;

use App\User;
use App\Model\ScrapType;
use App\Model\ScrapForm;
use App\Model\ScrapTypeColor;
use App\SelectedUser;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    protected $fillable = [

        'user_id',
        'product_id',
        'scrap_form_id',
        'quantity',
        'price',
        'status',
        'accepted_at',
        'rejected_at',
        'dispatched_on',
        'completed_on',
        'order_status',
        'payment_status',
        'credit_option',
        'order_type',
        'scrap_type_id',
        'scrap_color',
        'wash_type',
        'moisture',
        'shortage',
        'additional_information',
        'application',
        'paid_amount',
        'remaining_amount',
        'quantity_unit_id',
        'latitude',
        'longitude',
        'city',
        'state',
        'address',
        'pincode',
        'supply_type',
        'condition_of_scrap',
        'expected_price'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    //rating given by buyer for the order
    public function rating()
    {
        return $this->hasOne(BuyerRatingAndReview::class);
    }
    //rating given by buyer by admin
    public function adminbuyerRating()
    {
        return $this->hasOne(AdminBuyerRating::class);
    }
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function scrapType()
    {
        return $this->belongsTo(scrapType::class);
    }

    public function scrapForm()
    {
        return $this->belongsTo(scrapForm::class);
    }

    public function scrapTypeColor()
    {
        return $this->belongsTo(scrapTypeColor::class);
    }
    public function quantityUnit()
    {
        return $this->belongsTo(QuantityUnit::class);
    }

    public function payment()
    {
        return $this->hasMany(BuyerPaymentHistory::class)->orderBy('id', 'DESC');
    }

    //order issue respond by admin response
    public function response()
    {
        return $this->hasMany(AdminBuyerResponse::class);
    }

    public function sellerResponse()
    {
        return $this->hasMany('\App\Model\OrderSellerResponse', 'order_id', 'id');
    }


    public function buyerRequestLog()
    {
        return $this->hasMany(BuyerRequestLog::class)->orderBy('id', 'DESC');
    }

    //custom order image
    public function orderImage()
    {
        return $this->hasMany(OrderImage::class);
    }

    public function getOrederStatusData($orderStatusType, $user_id)
    {
        $orders = Order::where('user_id', $user_id)
            ->with('product.scrapType');


        if ($orderStatusType == ONGOINGORDER) {
            $orders->where('status', ACTIVE)
                ->where(function ($query) {
                    $query->where('order_status', config('constants.ORDERSTATUS.ACCEPTED'));
                    $query->orWhere('order_status', config('constants.ORDERSTATUS.DISPATCHED'));
                });
        }
        if ($orderStatusType == ORDERREQUEST) {
            $orders->where('status', INACTIVE)
                ->where('order_status', config('constants.ORDERSTATUS.PLACED'));
        }

        $orders = $orders->with('scrapType', 'orderImage', 'scrapTypeColor', 'quantityUnit:id,unit_name');
        $orders = $orders->paginate(ITEM_PER_PAGE);


        /* This iteration change the date format of validity and requested_on in the farmat of 02 Feb 2021 */
        foreach ($orders as $order) {
            if ($order->product) {
                $order->product->validity =  $order->product->validity ? dateFormat($order->product->validity) : '';
            }
            $order->requested_on = dateFormat($order->created_at);
        }

        return $orders;
    }


    public function getOrderDetails($orderStatusType, $orderId, $userId)
    {
        $orderDetails = Order::where('user_id', $userId)->where('id', $orderId)
            // ->with(['product' => function ($q) {
            //     $q->select('id', 'scrap_type_id', 'scrap_type_color_id', 'validity', 'wash_type', 'application', 'quantity')->with('scrapType:id,scrap_type_name', 'scrapTypeColor:id,color_name');
            // }]);

            ->with('product.scrapType', 'product.productImages', 'orderImage');


        if ($orderStatusType == ONGOINGORDER) {
            $orderDetails->where('status', ACTIVE)
                ->where(function ($query) {
                    $query->where('order_status', config('constants.ORDERSTATUS.ACCEPTED'));
                    $query->orWhere('order_status', config('constants.ORDERSTATUS.DISPATCHED'));
                });
        }
        if ($orderStatusType == ORDERREQUEST) {
            $orderDetails->where('status', INACTIVE)
                ->where('order_status', config('constants.ORDERSTATUS.PLACED'));
        }
        if ($orderStatusType == ORDERHISTORY) {
            $orderDetails->where(function ($query) {
                $query->where('status', ACTIVE)->where('order_status', config('constants.ORDERSTATUS.DELIVERED'));
                $query->orWhere('status', REJECTED);
            });
        }
        $orderDetails = $orderDetails->with('scrapType', 'quantityUnit:id,unit_name', 'scrapForm');

        return $orderDetails->first();
    }


    public function getOrderHistory($scrapType = [], $fromDate = null, $toDate = null)
    {

        $orders = Order::where('user_id', Auth::user()->id)
            ->where(function ($query) {
                $query->where('status', ACTIVE)->where('order_status', config('constants.ORDERSTATUS.DELIVERED'));
                $query->orWhere('status', REJECTED);
            });

        if ($scrapType) {
            $orders = $orders->whereIn('scrap_type_id', $scrapType);
        }
        if ($fromDate) {
            $orders = $orders->whereDate('created_at', '>=', Carbon::parse($fromDate));
        }
        if ($toDate) {
            $orders = $orders->whereDate('created_at', '<=', Carbon::parse($toDate));
        }
        $orders = $orders->with('product.scrapType', 'orderImage', 'product.productImages', 'quantityUnit:id,unit_name');
        $orders = $orders->with('scrapType', 'orderImage', 'quantityUnit:id,unit_name');


        $orders = $orders->paginate(ITEM_PER_PAGE);
        foreach ($orders as $order) {
            $order->requested_on = dateFormat($order->created_at);
        }
        return $orders;
    }

    public function orderImages()
    {
        return $this->hasMany(OrderImage::class);
    }

    // Get Orders

    public function getOrders($latitude, $longitude, $limit, $scrap_type = null, $scrap_form = null, $scrap_type_color = null, $type)
    {
        if ($latitude && $longitude) {
            $orders = \App\Request::select('*', DB::raw("6371 * acos(cos(radians(" . $latitude . "))
            * cos(radians(latitude)) * cos(radians(longitude) - radians(" . $longitude . "))
           + sin(radians(" . $latitude . ")) * sin(radians(latitude))) AS distance"))
                ->orderBy('distance', 'DESC')
                // ->whereIn('request_status', [2, 3, 4, 5, 6, 7])
                ->where('post_status', 1)
                ->where('requested_to', 1)
                ->whereIn('user_type', [2, 3])
                ->where('request_type', 1)
                ->where('is_sold', 0)
                ->where('remaining_quantity', '>' ,0)

                // ->whereHas('selectedUsers', function ($query) {
                //     $query->where('user_type', 1)->where('user_id', Auth::user()->id);
                // })
                ->where(function ($query) {
                    $query->where('validity', '>=', Carbon::now());
                });


            if ($scrap_type) {
                $orders = $orders->where('scrap_type_id', $scrap_type);
            }
            if ($scrap_type_color) {
                $orders = $orders->where('scrap_type_color_id', $scrap_type_color);
            }
            if ($type == 'all') {
                $orders = $orders->with('requestImages', 'details.scrapForm', 'details.scrapType', 'quantityUnit:id,unit_name')->paginate(ITEM_PER_PAGE);
            } else {
                $orders = $orders->with('requestImages', 'details.scrapForm', 'details.scrapType', 'quantityUnit:id,unit_name')->limit(HOME_PER_PAGE_ITEM)->get();
            }


            $data = array();
            foreach ($orders as $key => $order) {
                $selected = SelectedUser::where('request_id', $order->id)->get();
                if (count($selected)) {
                    $userExist = SelectedUser::where(['request_id' => $order->id, 'user_id' => Auth::user()->id])->first();
                    if (!$userExist) {
                        unset($orders[$key]);
                    }
                }
                $order->validity =  $order->validity ? dateFormat($order->validity) : '';
                //  $order->price = $order->quantity ? $order->quantity * $order->per_unit_price : 0;
                $order->quantity = $order->quantity ?? 0;

                $soldRequest = \App\Request::where('request_id', $order->id)->whereIn('request_status', [7, 8, 9])->first();
                if (!$soldRequest) {
                    array_push($data, $order);
                }
            }
            return $data;
        }
    }

    public function getCreatedAtAttribute($date)
    {
        return dateFormat($date);
    }
}
