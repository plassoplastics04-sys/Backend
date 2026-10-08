<?php

namespace App\Http\Controllers\Api\v2\Seller;

use App\Http\Controllers\Controller;
use App\Model\SellerRatingAndReview;
use App\RatingAndReviewSeller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingAndReviewController extends Controller
{

     // For Swagger Method For ratingAndReview

    /**
     * @OA\Post(
     *     path="/plasso-plastic/api/v2/seller/rating-review/",
     *   @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *         ),
     *     tags={"Seller"},
     *     summary="rating-review",
     *     description="Multiple status values can be provided with comma separated string",
     *     security={{"bearerAuth":{}}},
     
     *     operationId="ratingAndReview_seller",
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
     *     @OA\Parameter(
     *         name="transaction",
     *         in="query",
     *         description="Enter transaction",
     *         required=true,
     *         explode=true,
     *         @OA\Schema( 
     *             type="number",
     *         )
     *     ),
      *     @OA\Parameter(
     *         name="quality_of_order",
     *         in="query",
     *         description="Enter quality_of_order",
     *         required=true,
     *         explode=true,
     *         @OA\Schema( 
     *             type="number",
     *         )
     *     ),
      *     @OA\Parameter(
     *         name="delivery",
     *         in="query",
     *         description="Enter delivery",
     *         required=true,
     *         explode=true,
     *         @OA\Schema( 
     *             type="number",
     *         )
     *     ),
      *     @OA\Parameter(
     *         name="others",
     *         in="query",
     *         description="Enter others",
     *         required=true,
     *         explode=true,
     *         @OA\Schema( 
     *             type="number",
     *         )
     *     ),
      *        @OA\Parameter(
     *         name="review",
     *         in="query",
     *         description="Enter review",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     * 
     * )
     */


    public function ratingAndReview(Request $request)
    {
        $valid = $request->validate([
            'request_id' => 'required|numeric|exists:requests,id',
            'transaction' => 'nullable|numeric|min:0|max:5',
            'quality_of_order' => 'nullable|numeric|min:0|max:5',
            'delivery' => 'nullable|numeric|min:0|max:5',
            'others' => 'nullable|numeric|min:0|max:5',
            'review'=>'nullable|string|max:254'
        ]);
            
        if ($valid) {
            $rating=($request->transaction+$request->quality_of_order+$request->delivery+$request->others)/4;
            $valid['rating']=$rating;
            $sellerId = Auth::user()->id;
            $ratingAndReview = RatingAndReviewSeller::where('seller_id', $sellerId)->where('request_id', $request->product_id)->first();
            if ($ratingAndReview) {
                unset($valid['request_id']);
                $res = $ratingAndReview->update($valid);
            } else {
                $valid['seller_id'] = $sellerId;
                $res = RatingAndReviewSeller::create($valid);
            }
            if ($res) {
                return res_success('Rating & review submitted successfully !');
            }
            return res_failed(trans('message.tryAgain'));
        }
    }
}
