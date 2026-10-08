<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\AdminBuyerResponse;
use App\Model\AdminSellerResponse;
use App\Model\Order;
use App\Model\SellerProduct;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderIssueAdminResponse extends Controller
{
    //function to get ongoing sale order(accepted and payment not recieved yet)
    public function sale(Request $request)
    {
        if ($request->ajax()) {


            try {
                $search = $request->search;
                $products = SellerProduct::where('status', ACTIVE)
                    ->where('payment_status', INACTIVE)
                    ->where(function ($status) {
                        $status->where('product_status', 2);
                        $status->orWhere('product_status', 3);
                        $status->orWhere('product_status', 4);
                    })
                    ->where(function ($q) use ($search) {
                        $q->where('id', 'LIKE', '%' . $search . '%');
                        $q->orWhereHas('seller', function ($query) use ($search) {
                            $query->where('name', 'LIKE', '%' . $search . '%');
                            $query->orWhere('email', 'LIKE', '%' . $search . '%');
                            $query->orWhere('company_name', 'LIKE', '%' . $search . '%');
                        });
                    });
                if ($request->from_date) {
                    $products = $products->whereDate('created_at', '>=', Carbon::parse($request->from_date));
                }
                if ($request->to_date) {
                    $products = $products->whereDate('created_at', '<=', Carbon::parse($request->to_date));
                }

                $products = $products->orderBy('id', 'ASC')->with('seller', 'scrapType', 'response.responedBy')->paginate(ITEM_PER_PAGE);



                foreach ($products as $key => $item) {
                    $products[$key]->created_on = $item->created_at->format('d M Y');
                }

                $count = SellerProduct::where('status', ACTIVE)
                    ->where('payment_status', INACTIVE)
                    ->where(function ($status) {
                        $status->where('product_status', 2);
                        $status->orWhere('product_status', 3);
                        $status->orWhere('product_status', 4);
                    })->count();
                return response()->json(['data' => $products, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }
        return view('admin.order-issue.sale');
    }


    //functo to save admin response
    public function saveSaleResponse(Request $request)
    {
        $request->validate(['response'=>'required']);
        $insert = [
            'seller_product_id' => $request->seller_product_id,
            'response' => $request->response,
            'responed_by' => Auth::user()->id
        ];
        $res = AdminSellerResponse::create($insert);
        if ($res) {
            return redirect()->back()->with(['message' => 'Response submitted successfully !', 'type' => 'success']);
        }
        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
    }


    //function to get ongoing purchase order(accepted and payment not recieved yet)
    public function purchase(Request $request)
    {
        if ($request->ajax()) {


            try {
                $search = $request->search;
                $products = Order::where('status', ACTIVE)
                    ->where('payment_status', INACTIVE)
                    ->where(function ($status) {
                        $status->where('order_status', 2);
                        $status->orWhere('order_status', 3);
                        $status->orWhere('order_status', 4);
                    })
                    ->where(function ($q) use ($search) {
                        $q->where('id', 'LIKE', '%' . $search . '%');
                        $q->orWhereHas('user', function ($query) use ($search) {
                            $query->where('name', 'LIKE', '%' . $search . '%');
                            $query->orWhere('email', 'LIKE', '%' . $search . '%');
                            $query->orWhere('company_name', 'LIKE', '%' . $search . '%');
                        });
                    });
                if ($request->from_date) {
                    $products = $products->whereDate('created_at', '>=', Carbon::parse($request->from_date));
                }
                if ($request->to_date) {
                    $products = $products->whereDate('created_at', '<=', Carbon::parse($request->to_date));
                }

                $products = $products->orderBy('id', 'ASC')->with('user', 'scrapType', 'response.responedBy')->paginate(ITEM_PER_PAGE);



                foreach ($products as $key => $item) {
                    $products[$key]->created_on = $item->created_at->format('d M Y');
                }

                $count = Order::where('status', ACTIVE)
                    ->where('payment_status', INACTIVE)
                    ->where(function ($status) {
                        $status->where('order_status', 2);
                        $status->orWhere('order_status', 3);
                        $status->orWhere('order_status', 4);
                    })->count();
                return response()->json(['data' => $products, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }
        return view('admin.order-issue.purchase');
    }


    public function saleIssueDetails($productId)
    {

        $productDetails = SellerProduct::where('id', $productId)
            ->with('seller', 'sellerProductImages', 'scrapType', 'adminRating', 'quantityUnit:id,unit_name')
            ->first();

        return view('admin.order-issue.sale-details', ['productDetails' => $productDetails]);
    }

    //functo to save admin response
    public function savePurchaseResponse(Request $request)
    {
        $request->validate(['response'=>'required']);
        $insert = [
            'order_id' => $request->order_id,
            'response' => $request->response,
            'responed_by' => Auth::user()->id
        ];
        $res = AdminBuyerResponse::create($insert);
        if ($res) {
            return redirect()->back()->with(['message' => 'Response submitted successfully !', 'type' => 'success']);
        }
        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
    }

    public function purchaseIssueDetails($orderId)
    {

       
        $orderDetails = Order::where('id', $orderId)
            ->with('user', 'product.productImages', 'product.scrapType', 'adminRating', 'product.quantityUnit')
            ->with('scrapType','orderImage')
            ->with('quantityUnit:id,unit_name')
            ->first();


        return view('admin.order-issue.purchase-details', ['orderDetails' => $orderDetails]);
    }
}
