<?php

namespace App\Http\Controllers\Api\v2\User;

use App\BuyerCustomRequest;
use App\Http\Controllers\Controller;
use App\Model\BuyerRatingAndReview;
use App\Model\Order;
use App\Model\OrderImage;
use App\CustomOrderImage;
use App\Model\Product;
use App\RequestDetail;
use App\RequestImage;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{

    /*
    function to place buyer order request for product
        parameter [
            product_id => required
            required_quantity=>optional
            credit=>optional

        ]
    */
    public function orderRequest(Request $request)
    {
        if (!Auth::user()->status) {
            return res_success(trans('message.userNotVerified'));
        }
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'required_quantity' => 'nullable|numeric',
            'latitude' => 'required',
            'longitude' => 'required',
            'city' => 'nullable|string',
            'state' => 'nullable|string',
            'address'   => 'nullable|string',
            'pincode'   => 'required|numeric'
        ]);

        try {

            $user = Auth::user(); //geting login user/buyer 
            $product = Product::where('id', $request->product_id)->first(); //geting product details of requested product
            $credit_option = $request->credit_option ?? 0;
            if ($request->required_quantity && $product->available_quantity < $request->required_quantity) {
                //it checks the available quantity of product with requested quantity

                return res_failed('Quantity exceeded !');
            } elseif ($request->required_quantity && $product->available_quantity >= $request->required_quantity) {

                //it checks the quantity of product if the requested quantity is less than product quantity
                $price = ($product->price / $product->quantity) * $request->required_quantity; //calculate final price of requested quantity


                $order = [
                    'product_id' => $product->id,
                    'user_id' => $user->id,
                    'quantity' => $request->required_quantity,
                    'quantity_unit_id' => $product->quantity_unit_id,
                    'price' => $price,
                    'expected_price' => $request->expected_price,
                    'remaining_amount' => $price,
                    'credit_option' => $credit_option,
                    'order_type' => 1, //order of available product
                    'scrap_type_id' => $product->scrap_type_id,
                    'scrap_form_id' => $product->scrap_form_id,
                    'scrap_color' => $product->scrap_color,
                    'condition_of_scrap' => $product->condition_of_scrap,
                    'supply_type' => $product->supply_type,
                    'latitude' => $request->latitude,
                    'longitude' => $request->longitude,
                    'city' => $request->city ?? '',
                    'state' => $request->state ?? '',
                    'address' => $request->address ?? '',
                    'pincode' => $request->pincode


                ];
            } else {
                $order = [
                    'product_id' => $product->id,
                    'user_id' => $user->id,
                    'quantity' => $product->quantity,
                    'quantity_unit_id' => $product->quantity_unit_id,
                    'price' => $product->price,
                    'expected_price' => $request->expected_price,
                    'remaining_amount' => $product->price,
                    'credit_option' => $credit_option,
                    'order_type' => 1,
                    'scrap_type_id' => $product->scrap_type_id,
                    'scrap_form_id' => $product->scrap_form_id,
                    'scrap_color' => $product->scrap_color,
                    'condition_of_scrap' => $product->condition_of_scrap,
                    'supply_type' => $product->supply_type,
                    'latitude' => $request->latitude,
                    'longitude' => $request->longitude,
                    'city' => $request->city ?? '',
                    'state' => $request->state ?? '',
                    'address' => $request->address ?? '',
                    'pincode' => $request->pincode

                ];
            }

            $res = Order::create($order);
            if ($res) {

                Product::where('id', $product->id)->update(['available_quantity' => ($product->available_quantity - $request->required_quantity), 'sold_quantity' => $request->required_quantity + $product->sold_quantity]);
                sendFCM('Order request placed successfully !', $user);

                return res_success('Order request placed successfully !');
            }
            return res_failed(trans('message.tryAgain'));
        } catch (Exception $ex) {
            return res_exception($ex->getMessage());
        }
    }


    // Swagger Method Api for orderStatus

    /**
     * @OA\Post(
     *     path="/plasso-plastic/api/v2/user/order-status/",
     *   @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *         ),
     *     tags={"Buyer / User"},
     *     summary="order-status",
     *     description="Multiple status values can be provided with comma separated string",
     *     security={{"bearerAuth":{}}},
     
     *     operationId="orderStatus",
     *            @OA\Parameter(
     *         name="order_status_type",
     *         in="query",
     *         description="Enter Valid Order Status Type for getting status [It should be (1=>Request Status, 2=> Ongoing Request Status ,3=>History)]",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *            
     *             type="integer",
     *            
     *         )
     *     ),
     * 
     * )
     */



    /* it get the data of order status on the basis of order status,
        it take one argument that is order_status_type
     */
    public function orderStatus(Request $request)
    {
        $request->validate([
            'order_status_type' => 'required|numeric|in:1,2,3'
        ]);
        $user_id = Auth::user()->id;

        try {

            $requests = new \App\Request();
            $requests = $requests->requestProductStatusData($request, $user_id, 2);


            return res_success('success', $requests);
        } catch (Exception $ex) {
            return res_exception($ex->getMessage());
        }
    }

    // For Swagger Method For orderDetails

    /**
     * @OA\Post(
     *     path="/plasso-plastic/api/v2/user/order-details/",
     *   @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *         ),
     *     tags={"Buyer / User"},
     *     summary="order-details",
     *     description="Multiple status values can be provided with comma separated string",
     *     security={{"bearerAuth":{}}},
     
     *     operationId="orderDetails",
     *            @OA\Parameter(
     *         name="request_id",
     *         in="query",
     *         description="Enter Valid Request Id for getting details of Order",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *             type="integer",
     *         )
     *     ),
      * 
     * )
     */


    public function orderDetails(Request $request)
    {
        $request->validate([
            //     'order_status_type' => 'required|numeric|in:1,2,3',
            'request_id' => 'required|exists:requests,id'
        ]);

        try {
            $userId = Auth::user()->id;
            $requests = new \App\Request();
            $requestDetails = $requests->requestProductDetails($request->order_status_type, $request->request_id, $userId, 2);

            if ($requestDetails) {
                $requestStatus = [
                    'placed' => dateTimeFormat($requestDetails->created_at),
                    'progress' => $requestDetails->accepted_at ? dateTimeFormat($requestDetails->accepted_at) : '',
                    'in_process' => $requestDetails->in_process ? dateTimeFormat($requestDetails->in_process) : '',
                    'under_plasso' => $requestDetails->under_plasso ? dateTimeFormat($requestDetails->under_plasso) : '',
                    'delivery_in_process' => $requestDetails->delivery_initiated ? dateTimeFormat($requestDetails->delivery_initiated) : '',
                    'delivery_initiated' => $requestDetails->delivery_initiated ? dateTimeFormat($requestDetails->delivery_initiated) : '',
                    'delivery_completed' => $requestDetails->completed_on ? dateTimeFormat($requestDetails->completed_on) : '',
                    'completed' => $requestDetails->completed_on ? dateTimeFormat($requestDetails->completed_on) : ''
                ];
                $requestDetails->requestStatus = $requestStatus;
                $requestDetails->validity = $requestDetails->validity ? dateTimeFormat($requestDetails->validity) : '';
                $requestDetails->requested_at = dateTimeFormat($requestDetails->created_at);
            }
            if ($requestDetails) {
                $status = [
                    'placed' => dateTimeFormat($requestDetails->created_at),
                    'progress' => $requestDetails->accepted_at ? dateTimeFormat($requestDetails->accepted_at) : '',
                    'in_process' => $requestDetails->in_process ? dateTimeFormat($requestDetails->in_process) : '',
                    'under_plasso' => $requestDetails->under_plasso ? dateTimeFormat($requestDetails->under_plasso) : '',
                    'delivery_in_process' => $requestDetails->delivery_initiated ? dateTimeFormat($requestDetails->delivery_initiated) : '',
                    'delivery_initiated' => $requestDetails->delivery_initiated ? dateTimeFormat($requestDetails->delivery_initiated) : '',
                    'delivery_completed' => $requestDetails->completed_on ? dateTimeFormat($requestDetails->completed_on) : '',
                    'completed' => $requestDetails->completed_on ? dateTimeFormat($requestDetails->completed_on) : ''
                ];

                $rejectStatus = [
                    'placed' => dateTimeFormat($requestDetails->created_at),
                    'rejected_at' => $requestDetails->rejected_at ? dateTimeFormat($requestDetails->rejected_at) : ''
                ];

                if ($requestDetails->rejected_at) {
                    $requestDetails->requestStatus = $rejectStatus;
                } else {
                    $requestDetails->requestStatus = $status;
                }


                $requestDetails->requested_at = dateTimeFormat($requestDetails->created_at);
                $requestDetails->validity = $requestDetails->validity ? dateTimeFormat($requestDetails->validity) : '';

                $requestDetails->ratingAndReview;
            }

            return res_success('success !', $requestDetails);
        } catch (Exception $ex) {
            return res_exception($ex->getMessage());
        }
    }



    public function customOrderRequest(Request $request)
    {
        // dd(1);
        $valid = $request->validate([
            'scrap_type_id' => 'required|exists:scrap_types,id',
            'scrap_form_id' => 'required|exists:scrap_forms,id',
            'scrap_color' => 'required|string',
            'condition_of_scrap' => 'required|string',
            'supply_type' => 'required|string',
            'quantity' => 'required|numeric',
            'quantity_unit_id' => 'required|exists:quantity_units,id',
            'wash_type' => 'required|integer',
            'moisture' => 'required_if:wash_type,1|nullable',
            'shortage' => 'required_if:wash_type,0|nullable',
            'additional_information' => 'nullable|max:254',
            'application' => 'nullable|string',
            'expected_price' => 'nullable',
            "images.*"       =>  'required|image|mimes:jpeg,jpg,png|max:4096',
            'latitude' => 'required',
            'longitude' => 'required',
            'city' => 'nullable|string',
            'state' => 'nullable|string',
            'address'   => 'nullable|string',
            'pincode'   => 'required|numeric'
        ]);
        try {
            $user_id = Auth::user()->id;
            $valid['user_id'] = $user_id;
            $valid['order_type'] = 2;


            $orderId = Order::create($valid)->id;
            foreach ($request->images as $image) {
                $name = time() . $image->getClientOriginalName();
                $destination_path = "customOrderImage";
                $path = $image->storeAs($destination_path . '/' . $orderId, $name, 'public');
                $insert['order_id'] = $orderId;
                $insert['image'] = Storage::url($path);
                $res = OrderImage::create($insert);
            }
            if ($res) {
                return res_success('Custom order request placed successfully !');
            }
            return res_failed(trans('message.tryAgain'));
        } catch (Exception $ex) {
            return res_exception($ex->getMessage());
        }


        // Custom Buyer Request

        // $valid = $request->validate([
        //     'scrap_type_id' => 'required|exists:scrap_types,id',
        //     'scrap_form_id' => 'required|exists:scrap_forms,id',
        //     'scrap_color' => 'required|string',
        //     'condition_of_scrap' => 'required|string',
        //     'supply_type' => 'required|string',
        //     'quantity' => 'required|numeric',
        //     'quantity_unit_id' => 'required|exists:quantity_units,id',
        //     'wash_type' => 'required|integer',
        //     'moisture' => 'required_if:wash_type,1|nullable',
        //     'shortage' => 'required_if:wash_type,0|nullable',
        //     'additional_information' => 'nullable|max:254',
        //     'application' => 'nullable|string',
        //     'expected_price'=>'nullable',
        //     "images.*"       =>  'required|image|mimes:jpeg,jpg,png|max:4096',
        //     'latitude' => 'required',
        //     'longitude' => 'required',
        //     'city' => 'nullable|string',
        //     'state' => 'nullable|string',
        //     'address'   => 'nullable|string',
        //     'pincode'   => 'required|numeric'
        // ]);
        // try {
        //     $user_id = Auth::user()->id;
        //     $valid['user_id'] = $user_id;
        //     $valid['order_type'] = 2;


        //     $buyer_custom_request_id = BuyerCustomRequest::create($valid)->id;
        //     foreach ($request->images as $image) {
        //         $name = time() . $image->getClientOriginalName();
        //         $destination_path = "customOrderImage";
        //         $path = $image->storeAs($destination_path . '/' . $buyer_custom_request_id, $name, 'public');
        //         $insert['buyer_custom_request_id'] = $buyer_custom_request_id;
        //         $insert['image'] = Storage::url($path);
        //         $res=CustomOrderImage::create($insert);
        //     }
        //     if ($res) {
        //         return res_success('Custom order request placed successfully !');
        //     }
        //     return res_failed(trans('message.tryAgain'));
        // } catch (Exception $ex) {
        //     return res_exception($ex->getMessage());
        // }
    }

    /////


    public function getOrderHistoryData(Request $request)
    {

        try {
            $order = new Order();
            $orders = $order->getOrderHistory($request->scrap_type, $request->from_date, $request->to_date);
            return res_success('success', $orders);
        } catch (Exception $ex) {
            return res_exception($ex->getMessage());
        }
    }


    // Swagger Method Api for addOrderRequest
    /**
     * @OA\Post(
     *     path="/plasso-plastic/api/v2/user/custom-add-request/",
     *   @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *         ),
     *     tags={"Buyer / User"},
     *     summary="custom-add-request",
     *     description="Multiple status values can be provided with comma separated string",
     *     security={{"bearerAuth":{}}},
     
     *     operationId="addOrderRequest",
     *     @OA\Parameter(
     *         name="scrap_type_id",
     *         in="query",
     *         description="Enter Scrap Type Id (must be valid & exists in Scrap Types)",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(            
     *             type="integer",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="scrap_form_id",
     *         in="query",
     *         description="Enter Scrap Form Id (must be valid & exists in Scrap Forms)",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(  
     *             type="integer",
     *         )
     *     ),
     *      @OA\Parameter(
     *         name="scrap_color",
     *         in="query",
     *         description="Enter Scrap Color",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *             type="string",    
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
     *         name="quantity_unit_id",
     *         in="query",
     *         description="Enter Quantity Unit Id (must be valid & exists in Quantity Units)",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *             type="integer",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="wash_type",
     *         in="query",
     *         description="Enter Wash type (wash_type should be 0 or 1)",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *             type="integer",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="moisture",
     *         in="query",
     *         description="Enter moisture ",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *             type="integer",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="shortage",
     *         in="query",
     *         description="Enter shortage ",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *             type="integer",
     *         )
     *     ),
     *            @OA\Parameter(
     *         name="additional_information",
     *         in="query",
     *         description="Enter the Additional information (optional)",
     *         required=false,
     *         explode=true,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *            @OA\Parameter(
     *         name="application",
     *         in="query",
     *         description="Enter the application",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *             type="string",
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
     *     @OA\Parameter(
     *         name="supply_type",
     *         in="query",
     *         description="Enter String (must be [Ongoing , One Time]) ",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *             type="string",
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
     *        @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     description="Image to upload",
     *                     property="file",
     *                     type="file",
     *                ),
     *             )
     *         )
     *     ),
     * 
     * )
     */



    // New Custom Request For Buyer
    public function addOrderRequest(Request $request)
    {
        if (Auth::user()->status == INACTIVE) {
            return res_success(trans('message.sellerNotVerified'));
        }
        if (Auth::user()->status == REJECTED) {
            return res_success(trans('message.sellerRejected'));
        }
        $valid = $request->validate([
            'scrap_type_id' => 'required|exists:scrap_types,id',
            'scrap_color' => 'required|string',
            'scrap_form_id' => 'required|exists:scrap_forms,id',
            'application' => 'required',
            'condition_of_scrap' => 'nullable|string',
            'supply_type' => 'required|string',
            'quantity' => 'required|numeric',
            'quantity_unit_id' => 'required|exists:quantity_units,id',
            'wash_type' => 'required|integer',
            'moisture' => 'required_if:wash_type,1|nullable',
            'shortage' => 'required_if:wash_type,0|nullable',
            'price' => 'required',
            'additional_information' => 'nullable',
            "images.*"       =>  'nullable|image|mimes:jpeg,jpg,png|max:4096',
            "validity" => 'nullable|date',
            "latitude" => 'required',
            "longitude" => 'required',

        ]);
        try {
            $user = Auth::user();
            $requestData = [
                'user_id' => Auth::user()->id,
                'user_type' => 2,
                'request_type' => 1,
                'quantity' => $request->quantity,
                'quantity_unit_id' => $request->quantity_unit_id,
                'price' => $request->price,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
            ];
            DB::beginTransaction();
            $createRequest = \App\Request::create($requestData);
            if ($createRequest) {

                $requestDetailsData = [
                    'request_id' => $createRequest->id,
                    'scrap_color' => $request->scrap_color,
                    'scrap_type_id' => $request->scrap_type_id,
                    'scrap_form_id' => $request->scrap_form_id,
                    'supply_type' => $request->supply_type,
                    'wash_type' => $request->wash_type,
                    'moisture' => $request->moisture,
                    'shortage' => $request->shortage,
                    'application' => $request->application,
                    'additional_information' => $request->additional_information,
                    'latitude' => $request->latitude,
                    'longitude' => $request->longitude,
                    'state' => $request->state,
                    'city' => $request->city,
                    'address' => $request->address,
                    'pincode' => $request->pincode ?? 1111111,
                ];

                $detailsCreated = RequestDetail::create($requestDetailsData);
                if ($request->images != null) {
                    foreach ($request->images as $image) {
                        $name = time() . $image->getClientOriginalName();
                        $destination_path = "product";
                        $path = $image->storeAs($destination_path . '/' . $user->id, $name, 'public');
                        $insert['request_id'] = $createRequest->id;
                        $insert['image'] = Storage::url($path);
                        $res = RequestImage::create($insert);
                    }
                }
                sendFCM(trans('Request Added Successfully'), $user);
                DB::commit();
                return res_success(trans('Request Added Successfully !!'));
            }
        } catch (Exception $ex) {
            DB::rollBack();
            return res_exception($ex->getMessage());
        }
    }
}
