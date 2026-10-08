<?php

namespace App\Http\Controllers\Api\v2\Seller;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Model\Order;
use App\Model\OrderSellerResponse;
use App\Model\Product;
use App\Model\SellerProduct;
use Exception;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    // Request Using Seller Id
    public function requestList(Request $request)
    {
        $request->validate([
            'request_type' => 'required|numeric|in:1,2'
        ]);




        try {

            $seller = Auth::user(); //geting login user

            if ($request->request_type == 1) {
                $orderseller = OrderSellerResponse::where('seller_id', $seller->id)->where('response_status', 1)->with('responseOrder.orderImage', 'responseOrder.scrapType', 'responseOrder.quantityUnit')->get()->toArray(); //geting orders details
                $sellerProduct = SellerProduct::where('seller_id', $seller->id)->where('product_status', 1)->with('sellerProductImages', 'scrapType', 'quantityUnit')->get();
            }
            if ($request->request_type == 2) {
                $orderseller = OrderSellerResponse::where('seller_id', $seller->id)->whereIn('response_status', [2, 3, 4])->with('responseOrder.orderImage', 'responseOrder.scrapType', 'responseOrder.quantityUnit')->get()->toArray(); //geting orders details
                $sellerProduct = SellerProduct::where('seller_id', $seller->id)->whereIn('product_status', [2, 3])->with('sellerProductImages', 'scrapType', 'quantityUnit')->get();
            }

            foreach ($sellerProduct as $key => $product) {
                $product->orderType = 'seller_product';
                array_push($orderseller, $product);
            }




            $page = !empty($request->page) ? (int) $request->page : 1;
            $total = count($orderseller); //total items in array    
            $limit = 10; //per page    
            $totalPages = ceil($total / $limit); //calculate total pages
            $page = max($page, 1); //get 1 page when $request->page <= 0
            $page = min($page, $totalPages); //get last page when $request->page > $totalPages
            $offset = ($page - 1) * $limit;
            if ($offset < 0) $offset = 0;

            $ordersellers = [];
            if ((int)($totalPages) >= (int)($request->page)) {
                $ordersellers = array_slice($orderseller, $offset, $limit);
            }

            return response()->json([
                'status'     =>  200,
                'message'    =>  'Order list',
                'data'       =>  $ordersellers
            ]);
        } catch (Exception $ex) {
            return res_exception($ex->getMessage());
        }
    }
}
