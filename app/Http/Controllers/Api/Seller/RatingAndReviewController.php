<?php

namespace App\Http\Controllers\Api\Seller;

use App\Http\Controllers\Controller;
use App\Model\SellerRatingAndReview;
use App\RatingAndReviewSeller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingAndReviewController extends Controller
{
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
