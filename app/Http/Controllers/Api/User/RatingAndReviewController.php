<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Model\BuyerRatingAndReview;
use App\RatingAndReviewBuyer;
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
            'review' => 'nullable|string|max:254'
        ]);

             if ($valid) {
            $rating = ($request->transaction + $request->quality_of_order + $request->delivery + $request->others) / 4;
            $valid['rating'] = $rating;
            $userId = Auth::user()->id;
            $ratingAndReview = RatingAndReviewBuyer::where('user_id', $userId)->where('request_id', $request->product_id)->first();
            if ($ratingAndReview) {
                unset($valid['request_id']);
                $res = $ratingAndReview->update($valid);
            } else {
                $valid['user_id'] = $userId;
                $res = RatingAndReviewBuyer::create($valid);
            }
            if ($res) {
                return res_success('Rating & review submitted successfully !');
            }
            return res_failed(trans('message.tryAgain'));
        }
    }
}
