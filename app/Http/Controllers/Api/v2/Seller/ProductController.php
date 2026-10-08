<?php

namespace App\Http\Controllers\Api\v2\Seller;

use App\Http\Controllers\Controller;
use App\Model\SellerProduct;
use App\Model\SellerProductImage;
use App\Model\SellerRatingAndReview;
use App\RequestDeatil;
use App\RequestDetail;
use App\RequestImage;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function addProduct(Request $request)
    {
        //dd($request->all());
        if (Auth::user()->status == INACTIVE) {
            return res_success(trans('message.sellerNotVerified'));
        }
        if (Auth::user()->status == REJECTED) {
            return res_success(trans('message.sellerRejected'));
        }

        $valid = $request->validate([
            'scrap_type_id' => 'required|exists:scrap_types,id',
            'scrap_color' => 'required|string',
            'scrap_form' => 'required',
            'application' => 'required',
            'condition_of_scrap' => 'nullable|string',
            'supply_type' => 'required|string',
            'quantity' => 'required|numeric',
            'quantity_unit_id' => 'required|exists:quantity_units,id',
            'wash_type' => 'required|integer',
            'moisture' => 'required_if:wash_type,1|nullable',
            'shortage' => 'required_if:wash_type,0|nullable',
            'price' => 'required',
            'expected_price' => 'nullable',
            'additional_information' => 'nullable',
            "images.*"       =>  'required|image|mimes:jpeg,jpg,png|max:4096',
            "validity" => 'nullable|date',
            "latitude" => 'required',
            "longitude" => 'required',

        ]);
        //dd($request->images);
        try {

            if ($valid) {
                $seller = Auth::user();
                $valid['seller_id'] = $seller->id;
                $valid['remaining_amount'] = $request->price;
                $valid['scrap_form_id'] = $request->scrap_form;
                $ProductId = SellerProduct::create($valid)->id;
                foreach ($request->images as $image) {
                    $name = time() . $image->getClientOriginalName();
                    $destination_path = "product";
                    $path = $image->storeAs($destination_path . '/' . $seller->id, $name, 'public');
                    $insert['seller_product_id'] = $ProductId;
                    $insert['image'] = Storage::url($path);
                    $res = SellerProductImage::create($insert);
                }
                sendFCM(trans('message.productAdded'), $seller);


                return res_success(trans('message.productAdded'));
            }
        } catch (Exception $ex) {
            return res_exception($ex->getMessage());
        }
    }


     // Swagger Method Api for productStatus

    /**
     * @OA\Post(
     *     path="/plasso-plastic/api/v2/seller/product/status/",
     *   @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *         ),
     *     tags={"Seller"},
     *     summary="product/status",
     *     description="Multiple status values can be provided with comma separated string",
     *     security={{"bearerAuth":{}}},
     
     *     operationId="productStatus",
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


    /* 
        function to get order status data of seller product  for both type of status(order status & sell history)
    */
    public function productStatus(Request $request)
    {
        $request->validate([
            'order_status_type' => 'required|numeric|in:1,2,3'
        ]);
        $user_id = Auth::user()->id;

        try {

            $requests = new \App\Request();
            $requests = $requests->requestProductStatusData($request, $user_id, 1);


            return res_success('success', $requests);
        } catch (Exception $ex) {
            return res_exception($ex->getMessage());
        }
    }


    // For Swagger Method For productStatusDetails

    /**
     * @OA\Post(
     *     path="/plasso-plastic/api/v2/seller/product/status-details/",
     *   @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *         ),
     *     tags={"Seller"},
     *     summary="status-details",
     *     description="Multiple status values can be provided with comma separated string",
     *     security={{"bearerAuth":{}}},
     
     *     operationId="productStatusDetails",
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



    // This function is used for product order & history status details.It take seller_product_id

    function productStatusDetails(Request $request)
    {

        $request->validate([
            //     'order_status_type' => 'required|numeric|in:1,2,3',
            'request_id' => 'required|exists:requests,id'
        ]);

        try {
            $userId = Auth::user()->id;
            $requests = new \App\Request();
            $requestDetails = $requests->requestProductDetails($request->order_status_type, $request->request_id, $userId,1);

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


    // Swagger Method Api for customProduct
    /**
     * @OA\Post(
     *     path="/plasso-plastic/api/v2/seller/custom-product/",
     *   @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *         ),
     *     tags={"Seller"},
     *     summary="custom-product",
     *     description="Multiple status values can be provided with comma separated string",
     *     security={{"bearerAuth":{}}},
     
     *     operationId="customProduct",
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
     *                     property="images",
     *                     type="file",
     *                ),
     *             )
     *         )
     *     ),
     * 
     * )
     */



    // New Api For Add product / custom request for Seller
    public function customProduct(Request $request)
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
            "images.*"       =>  'required|image|mimes:jpeg,jpg,png|max:4096',
            "validity" => 'nullable|date',
            "latitude" => 'required',
            "longitude" => 'required',

        ]);

        try {
            $seller = Auth::user();
            $requestData = [
                'user_id' => Auth::user()->id,
                'user_type' => 1,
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
                foreach ($request->images as $image) {
                    $name = time() . $image->getClientOriginalName();
                    $destination_path = "product";
                    $path = $image->storeAs($destination_path . '/' . $seller->id, $name, 'public');
                    $insert['request_id'] = $createRequest->id;
                    $insert['image'] = Storage::url($path);
                    $res = RequestImage::create($insert);
                }
                sendFCM(trans('message.productAdded'), $seller);
                DB::commit();
                return res_success(trans('message.productAdded'));
            }
        } catch (Exception $ex) {
            DB::rollBack();
            return res_exception($ex->getMessage());
        }
    }
}
