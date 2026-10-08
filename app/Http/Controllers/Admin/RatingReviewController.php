<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\AdminBuyerRating;
use App\Model\AdminSellerRating;
use App\Model\Order;
use App\Model\SellerProduct;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;

class RatingReviewController extends Controller
{
    public function adminSellerRating(Request $request)
    {
        if ($request->ajax()) {


            try {
                $search = $request->search;
                $rating = AdminSellerRating::groupBy('seller_id')
                    ->selectRaw('avg(rating) as rating, seller_id');
                $rating = $rating->whereHas('seller', function ($query) use ($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%');
                });
                if ($request->from_date) {
                    $rating = $rating->whereDate('created_at', '>=', Carbon::parse($request->from_date));
                }
                if ($request->to_date) {
                    $rating = $rating->whereDate('created_at', '<=', Carbon::parse($request->to_date));
                }
                if ($request->rating) {
                    $ratings = [$request->rating, $request->rating + 1];
                    $rating = $rating->whereBetween('rating', $ratings);
                }

                $rating = $rating->with('seller')->paginate(ITEM_PER_PAGE);

                foreach ($rating as $rate) {
                    $rate->rating = round($rate->rating, 1);
                    $rate->seller->registered_on = dateFormat($rate->seller->created_at);
                }
                $count = AdminSellerRating::groupBy('seller_id')->count();
                // dd($rating);
                return response()->json(['data' => $rating, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }

        return view('admin.rating-review.seller');
    }


    public function adminSellerRatingDetails($seller_id)
    {
        return view('admin.rating-review.seller-details', ['sellerId' => $seller_id]);
    }


    public function adminSellerRatingDetailsData(Request $request)
    {
        dd($request->all());
        $sellerProduct = \App\Request::where('seller_id', $request->sellerId)
            ->where('completed_on', '!=', null)
            ->with('scrapType', 'scrapTypeColor', 'rating')
            ->paginate(ITEM_PER_PAGE);

        foreach ($sellerProduct as $product) {
            $product->requested_on = $product->created_at ? dateTimeFormat($product->created_at) : '';
            $product->completed_on = $product->completed_on ? dateTimeFormat($product->completed_on) : '';
        }
        $count = 0;
        return response()->json(['data' =>  $sellerProduct, 'count' => $count], SUCCESS);
    }




    //function for buyer
    public function adminBuyerRating(Request $request)
    {

        if ($request->ajax()) {
            try {
                $search = $request->search;
                $rating = AdminBuyerRating::groupBy('user_id')
                    ->selectRaw('avg(rating) as rating, user_id');
                $rating = $rating->whereHas('user', function ($query) use ($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%');
                });
                if ($request->from_date) {
                    $rating = $rating->whereDate('created_at', '>=', Carbon::parse($request->from_date));
                }
                if ($request->to_date) {
                    $rating = $rating->whereDate('created_at', '<=', Carbon::parse($request->to_date));
                }
                if ($request->rating) {
                    $ratings = [$request->rating, $request->rating + 1];
                    $rating = $rating->whereBetween('rating', $ratings);
                }

                $rating = $rating->with('user')->paginate(ITEM_PER_PAGE);

                foreach ($rating as $rate) {
                    $rate->rating = round($rate->rating, 1);
                    $rate->user->registered_on = dateFormat($rate->user->created_at);
                }
                $count = AdminBuyerRating::groupBy('user_id')->count();
                return response()->json(['data' => $rating, 'count' => 0], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }

        return view('admin.rating-review.buyer');
    }

    public function adminBuyerRatingDetails($user_id)
    {
        return view('admin.rating-review.buyer-details', ['userId' => $user_id]);
    }

    public function adminBuyerRatingDetailsData(Request $request)
    {
        $sellerProduct = Order::where('user_id', $request->userId)
            ->where('completed_on', '!=', null)
            ->with('scrapType', 'scrapTypeColor', 'rating')
            ->paginate(ITEM_PER_PAGE);

        foreach ($sellerProduct as $product) {
            $product->requested_on = $product->created_at ? dateTimeFormat($product->created_at) : '';
            $product->completed_on = $product->completed_on ? dateTimeFormat($product->completed_on) : '';
        }
        $count = 0;
        return response()->json(['data' =>  $sellerProduct, 'count' => $count], SUCCESS);
    }
}
