<?php

namespace App\Http\Controllers\Api\v2\User;

use App\Http\Controllers\Controller;
use App\Model\AdminBuyerRating;
use App\Model\Advertisement;
use App\Model\Banner;
use App\Model\BuyerNotification;
use App\Model\BuyerRatingAndReview;
use App\Model\Product;
use App\RatingAndReviewBuyer;
use App\RequestDetail;
use App\RequestImage;
use App\Seller;
use App\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    // It check the status of the seller (verified by admin or not)
    public function checkStatus(Request $request)
    {
        try {

            $seller = Auth::user();
            if ($seller->status == ACTIVE) {

                $res = [
                    'is_verified' => ACTIVE
                ];

                return res(SUCCESS, 'success !', $res);
            } elseif ($seller->status == INACTIVE) {
                $res = [

                    'is_verified' => INACTIVE
                ];

                return res(SUCCESS, trans('message.userNotVerified'), $res);
            } else {
                $res = [

                    'is_verified' => REJECTED,
                    'message' => $seller->rejection_reason,
                    'rejected_at' => $seller->rejected_at ? dateTimeFormat($seller->rejected_at) : ''
                ];

                return res(SUCCESS, trans('message.userRejected'), $res);
            }
        } catch (Exception $ex) {
            return res_failed($ex->getMessage());
        }
    }

    // Swagger Method Api for Home
    /**
     * @OA\Post(
     *     path="/plasso-plastic/api/v2/user/home/",
     *   @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *         ),
     *     tags={"Buyer / User"},
     *     summary="home",
     *     description="Multiple status values can be provided with comma separated string",
     *     security={{"bearerAuth":{}}},
     
     *     operationId="home",
     *        @OA\Parameter(
     *         name="latitude",
     *         in="query",
     *         description="Enter latitude",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *             type="number",
     *         )
     *     ),
     *        @OA\Parameter(
     *         name="longitude",
     *         in="query",
     *         description="Enter longitude",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *             type="number",
     *         )
     *     ),
     * 
     * 
     * )
     */



    public function home(Request $request)
    {
        // return Auth::user();
        if (!Auth::user()->status) {

            return res_success(trans('message.userNotVerified'));
        }
        try {
            $currentDate = date('Y-m-d');
            $banners = Banner::where('user_type', BUYER)
                ->where('start_date', '<=', $currentDate)
                ->where('end_date', '>=', $currentDate)
                ->get();

            $advs = Advertisement::where('user_type', BUYER)
                ->where('start_date', '<=', $currentDate)
                ->where('end_date', '>=', $currentDate)
                ->get();
            $product = new Product;
            $self_rating = AdminBuyerRating::Where('user_id', Auth::user()->id)->pluck('rating')->avg();
            $products = $product->getProducts($request->latitude, $request->longitude, ITEM_PER_PAGE, $request->scrap_type, $request->scrap_type_color, $request->scrap_form, $type = 'home');

            $rating = new RatingAndReviewBuyer();
            $notificationCount = BuyerNotification::where('user_id', Auth::user()->id)->where('status', INACTIVE)->count();



            $res = [
                'banner' => $banners,
                'advertisement' => $advs,
                'products' => $products ?? [],
                'self_rating' => $self_rating ?? 0,
                'rating' => $rating->getRating(),
                'notification_count' => $notificationCount
            ];
            // $res = [
            //     'banner' => $banners,
            //     'advertisement' => $advs,
            //     'products' =>  [],
            //     'rating' => $rating->getRating(),
            //     'notification_count' => $notificationCount
            // ];
            return res_success('success', $res);
        } catch (Exception $ex) {
            return res_exception($ex->getMessage());
        }
    }


    // Swagger Method Api for view-all-product
    /**
     * @OA\Post(
     *     path="/plasso-plastic/api/v2/user/view-all-product/",
     *   @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *         ),
     *     tags={"Buyer / User"},
     *     summary="view-all-product",
     *     description="Multiple status values can be provided with comma separated string",
     *     security={{"bearerAuth":{}}},
     
     *     operationId="viewAllProduct",
     *        @OA\Parameter(
     *         name="latitude",
     *         in="query",
     *         description="Enter latitude",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *             type="number",
     *         )
     *     ),
     *        @OA\Parameter(
     *         name="longitude",
     *         in="query",
     *         description="Enter longitude",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *             type="number",
     *         )
     *     ),
     * 
     * )
     */




    public function viewAllProduct(Request $request)
    {
        try {

            $product = new \App\Request;
            $products = $product->getOrders($request->latitude, $request->longitude, ITEM_PER_PAGE, $request->scrap_type, $request->scrap_type_color, $request->scrap_form, $type = 'all');
            return res_success('success', $products);

            //change on the request of plasso
            // return res_success('success', ['data' => [], 'total' => 0]);
        } catch (Exception $ex) {
            return res_exception($ex->getMessage());
        }
    }

    // For Swagger Method For getproductDetails

    /**
     * @OA\Post(
     *     path="/plasso-plastic/api/v2/user/product-details/",
     *   @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *         ),
     *     tags={"Buyer / User"},
     *     summary="product-details",
     *     description="Multiple status values can be provided with comma separated string",
     *     security={{"bearerAuth":{}}},
     
     *     operationId="getProductDetails",
     *            @OA\Parameter(
     *         name="request_id",
     *         in="query",
     *         description="Enter Valid Request Id for getting details of product",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *             type="integer",
     *         )
     *     ),
     * 
     * )
     */

    public function getProductDetails(Request $request)
    {
        $request->validate(['request_id' => 'required|exists:requests,id']);
        try {
            $requestDetails = \App\Request::where('id', $request->request_id)->with('details', 'details.scrapType', 'details.scrapForm', 'requestImages', 'quantityUnit:id,unit_name')->first();
            if ($requestDetails)
                $requestDetails->validity = $requestDetails->validity ? dateFormat($requestDetails->validity) : null;
            return res_success('details', $requestDetails);
        } catch (Exception $ex) {
            return res_exception($ex->getMessage());
        }
    }


    // For Swagger Method For requestNow

    /**
     * @OA\Post(
     *     path="/plasso-plastic/api/v2/user/request-now/",
     *   @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *         ),
     *     tags={"Buyer / User"},
     *     summary="request-now",
     *     description="Multiple status values can be provided with comma separated string",
     *     security={{"bearerAuth":{}}},
     
     *     operationId="requestNow",
     *            @OA\Parameter(
     *         name="request_id",
     *         in="query",
     *         description="Enter Valid Request Id for getting details of product",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *             type="integer",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="quantity",
     *         in="query",
     *         description="Enter Quantity",
     *         required=true,
     *         explode=true,
     *         @OA\Schema( 
     *             type="number",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="price",
     *         in="query",
     *         description="Enter Price ",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *             type="number",
     *         )
     *     ), 
     *        @OA\Parameter(
     *         name="latitude",
     *         in="query",
     *         description="Enter latitude",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *             type="number",
     *         )
     *     ),
     *        @OA\Parameter(
     *         name="longitude",
     *         in="query",
     *         description="Enter longitude",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *             type="number",
     *         )
     *     ),
     *        @OA\Parameter(
     *         name="address",
     *         in="query",
     *         description="Enter address",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     * 
     * )
     */


    // Request Now 

    public function requestNow(Request $request)
    {

        $data = $request->validate([
            'request_id' => 'required|exists:requests,id',
            'quantity' => 'required',
            'images'       =>  'nullable',
            'price' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
            'address' => 'required'
        ]);

        $exist = \App\Request::where('request_id', $request->request_id)
            ->where('user_id', Auth::user()->id)
            ->where('user_type', 2)
            ->where('request_type', 2)
            ->first();
        if ($exist) {
            return res_failed('We have received your Request for this item. You may make another.
            ');
        }

        $requestDetails = \App\Request::where('id', $request->request_id)
            ->with('details')
            ->first();

        // return $requestDetails;
        try {
            $user = Auth::user();
            $data = [
                'user_id' => Auth::user()->id,
                'user_type' => 2,
                'request_id' => $request->request_id,
                'request_type' => 2,
                'quantity' => $request->quantity,
                'quantity_unit_id' => $requestDetails->quantity_unit_id,
                'price' => $request->price,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'product_type' => 0
            ];
            DB::beginTransaction();
            $image_created = RequestImage::where('request_id', $request->request_id)->first();
            $product_image = $image_created->image;
            // dd($product_image);
            $createRequest = \App\Request::create($data);
            if ($createRequest) {

                $requestDetailsData = [
                    'request_id' => $createRequest->id,
                    'scrap_color' => $requestDetails->details->scrap_color,
                    'scrap_type_id' => $requestDetails->details->scrap_type_id,
                    'scrap_form_id' => $requestDetails->details->scrap_form_id,
                    'supply_type' => $requestDetails->details->supply_type,
                    'wash_type' => $requestDetails->details->wash_type,
                    'moisture' => $requestDetails->details->moisture,
                    'shortage' => $requestDetails->details->shortage,
                    'application' => $requestDetails->details->application,
                    'additional_information' => $requestDetails->details->additional_information,
                    'latitude' => $request->latitude,
                    'longitude' => $request->longitude,
                    'state' => $request->state,
                    'city' => $request->city,
                    'address' => $request->address,
                    'pincode' => $request->pincode ?? 111111,
                ];

                $detailsCreated = RequestDetail::create($requestDetailsData);
                // dd($request);
                if ($request->images  !== null && count($request->images)) {
                    foreach ($request->images as $image) {
                        $name = time() . $image->getClientOriginalName();
                        $destination_path = "product";
                        $path = $image->storeAs($destination_path . '/' . $user->id, $name, 'public');
                        $insert['request_id'] = $createRequest->id;
                        $insert['image'] = Storage::url($path);
                        $res = RequestImage::create($insert);
                    }
                } else {
                    $insert['request_id'] = $createRequest->id;
                    $insert['image'] = $product_image;
                    $res = RequestImage::create($insert);
                    // dd($res);
                }
                // quantity and available quantity
                $requestDetails = \App\Request::where('id', $request->request_id)
                    ->with('details')
                    ->first();
                // dd($requestDetails);
                if ($detailsCreated) {
                    if ($requestDetails->remaining_quantity != 0 || $requestDetails->remaining_quantity != null) {

                        $remainingQuantity = (($requestDetails->remaining_quantity) - ($request->quantity));
                        if ($requestDetails->reserved_quantity != 0 || $requestDetails->reserved_quantity != null) {
                            $reserved_quantity = (($requestDetails->reserved_quantity) + ($request->quantity));
                        } else {
                            $reserved_quantity = $request->quantity;
                        }
                        $requestQuantityData = [

                            'remaining_quantity' => $remainingQuantity,
                            'reserved_quantity' => $reserved_quantity,

                        ];

                        \App\Request::where('id', $request->request_id)->update($requestQuantityData);
                    }

                    // dd($remainingQuantity);
                    elseif ($requestDetails->remaining_quantity == 0 || $requestDetails->remaining_quantity == null) {
                        $remainingQuantity = (($requestDetails->quantity) - ($request->quantity));

                        $requestQuantityData = [

                            'remaining_quantity' => $remainingQuantity,
                            'reserved_quantity' => $request->quantity,

                        ];

                        \App\Request::where('id', $request->request_id)->update($requestQuantityData);
                    }
                    $requestDetails = \App\Request::where('id', $request->request_id)
                        ->with('details')
                        ->first();
                    // if ($requestDetails->quantity ==  $requestDetails->reserved_quantity) {
                    //     \App\Request::where('id', $request->request_id)->first()->update(['is_sold' => 1]);
                    // } else {
                    //     \App\Request::where('id', $request->request_id)->first()->update(['is_sold' => 0]);
                    // }
                    // if ($requestDetails->remaining_quantity ==  0) {

                    //     \App\Request::where('id', $request->request_id)->first()->update(['is_sold' => 1]);
                    // } else {
                    //     \App\Request::where('id', $request->request_id)->first()->update(['is_sold' => 0]);
                    // }
                }


                sendFCM(trans('We have received your request. !!'), $user);
                DB::commit();
                return res_success(trans('We have received your request. !!'));
            }
        } catch (Exception $ex) {
            DB::rollBack();
            return res_exception($ex->getMessage());
        }
    }


    public function tryAgain()
    {
        try {
            $seller = Auth::user();
            if (User::where('id', $seller->id)->delete()) {
                return res_success('Buyer deleted successfully !');
            }
        } catch (Exception $ex) {
            return res_failed($ex->getMessage());
        }
    }

    // For Swagger Method For getDeviceToken_seller

    /**
     * @OA\Post(
     *     path="/plasso-plastic/api/v2/user/device-token/",
     *   @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *         ),
     *     tags={"Buyer / User"},
     *     summary="device-token",
     *     description="Multiple status values can be provided with comma separated string",
     *     security={{"bearerAuth":{}}},
     
     *     operationId="getDeviceToken",
     *            @OA\Parameter(
     *         name="device_token",
     *         in="query",
     *         description="Enter Device token",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
      * 
     * )
     */




    public function getDeviceToken(Request $request)
    {
        $request->validate(['device_token' => 'required']);
        try {
            $res = User::where('id', Auth::user()->id)->update(['device_token' => $request->device_token]);
            if ($res) {
                return res_success('success');
            }
            return res_failed('Failed');
        } catch (Exception $ex) {
            return res_exception($ex->getMessage());
        }
    }


    // For Swagger Method For getNotification

    /**
     * @OA\Get(
     *     path="/plasso-plastic/api/v2/user/notification/",
     *   @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *         ),
     *     tags={"Buyer / User"},
     *     summary="notification",
     *     description="Multiple status values can be provided with comma separated string",
     *     security={{"bearerAuth":{}}}, 
     * )
     */



    public function getNotification()
    {
        $notification = BuyerNotification::where('user_id', Auth::user()->id)
            ->orderBy('id', 'DESC')
            ->get()
            ->groupBy(function ($val) {
                return Carbon::parse($val->created_at)->format('d M Y');
            });
        $list = [];
        foreach ($notification as $key => $value) {
            foreach ($value as $k => $v) {
                $v->time = timeFormat($v->created_at);
            }
            $list[] = array(
                'date' => $key,
                'list' => $value
            );
        }
        $notification = $list;


        return res_success('Notification list', ['notification' => $notification]);
    }
        public function deleteAccount(Request $request)
    {
        try {
            $user = User::findOrFail(Auth::user()->id);
            $exist =  $user->update(['is_deleted' => 1]);

            if ($exist) {
                return res_success('Deleted Successfully');
            } else {
                return res_failed(trans('Account deletion request could not complete at this moment.'));
            }
           
        } catch (Exception $x) {

            return res_failed($x->getMessage());
        }
    }
}
