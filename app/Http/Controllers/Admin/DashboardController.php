<?php

namespace App\Http\Controllers\Admin;

use App\Admin;
use App\Http\Controllers\Controller;
use App\Model\Order;
use App\Model\Product;
use App\Model\SellerProduct;
use App\Seller;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
   public function index()
   {
      // dd('dashboard');
      //update login user login time

      $dateTime = Carbon::now()->format('Y-m-d h:i:s');
      Admin::where('id', Auth::user()->id)->update(['login_at' => $dateTime]);
      // dashboard data      
      $totalSeller = Seller::where('status', ACTIVE)->count();
      $totalBuyer = User::where('status', ACTIVE)->count();
      $sellerAccountRequest = Seller::where('status', INACTIVE)->count();
      $buyerAccountRequest = User::where('status', INACTIVE)->count();
      $sellerRequest = \App\Request::where('user_type', 1)->where('request_type', 1)->where('request_status', 0)->count();
      $sellerOngoingRequest = \App\Request::where('user_type', 1)->where('request_type', 1)->whereIn('request_status', [1, 2, 3, 4, 5, 6, 7, 8])->count();

      $sellerCompletedRequest =  \App\Request::where('user_type', 1)->where('request_type', 1)->where('request_status', 9)->count();

      $buyerRequest = \App\Request::where('user_type', 2)->where('request_type', 1)->where('request_status', 0)->count();
      $buyerOngoingRequest = \App\Request::where('user_type', 2)->where('request_type', 1)->whereIn('request_status', [1, 2, 3, 4, 5, 6, 7, 8])->count();

      $buyerCompletedRequest = \App\Request::where('user_type', 2)->where('request_type', 1)->where('request_status', 9)->count();

      $buyerGraphData = User::select(DB::raw('COUNT(id) as count'), DB::raw('MONTHNAME(created_at) as monthname'))->where('status', ACTIVE)->groupBy('monthname')->get();

      $inventoryProduct =  \App\Request::where('user_type', 3)->where('request_type', 1)->where('status', 1)->count();
      $inventoryProductseller =  \App\Request::where('user_type', 3)->where('request_type', 1)->where('requested_to', 1)->where('status', 1)->count();
      $inventoryProductbuyer =  \App\Request::where('user_type', 3)->where('request_type', 1)->where('requested_to', 2)->where('status', 1)->count();
      $inventoryDelieveredProducts =  \App\Request::whereIn('user_type', [1, 2])->where('request_type', 2)->whereIn('request_status', [7,8,9])->count();
      // dd($inventoryDelieveredProducts);
      //  Initializing month variables value to 0
      $January = $February = $March = $April = $May = $June = $July = $August = $September = $October = $November = $December = 0;

      //  Declaring month array which consists of months name
      $month = [
         'January',
         'February',
         'March',
         'AprilbuyerGraphData',
         'May',
         'June',
         'July',
         'August',
         'September',
         'October',
         'November',
         'December',
      ];

      foreach ($buyerGraphData as $val) {

         foreach ($month as $m) {


            if ($m == $val->monthname) {

               $$m = $val->count;
            }
         }
      }
      $gdata =   [$January, $February, $March, $April, $May, $June, $July, $August, $September, $October, $November, $December];


      // Graph For Total Sellers

      $sellerGraphData = Seller::select(DB::raw('COUNT(id) as count'), DB::raw('MONTHNAME(created_at) as monthname'))->where('status', ACTIVE)->groupBy('monthname')->get();


      //  Initializing month variables value to 0
      $January = $February = $March = $April = $May = $June = $July = $August = $September = $October = $November = $December = 0;

      //  Declaring month array which consists of months name
      $month = [
         'January',
         'February',
         'March',
         'AprilbuyerGraphData',
         'May',
         'June',
         'July',
         'August',
         'September',
         'October',
         'November',
         'December',
      ];

      foreach ($sellerGraphData as $val) {

         foreach ($month as $m) {


            if ($m == $val->monthname) {

               $$m = $val->count;
            }
         }
      }
      $sdata =   [$January, $February, $March, $April, $May, $June, $July, $August, $September, $October, $November, $December];


      return view(
         'admin.dashboard',
         [
            'totalSeller' => $totalSeller,
            'totalBuyer' => $totalBuyer,
            'sellerAccountRequest' => $sellerAccountRequest,
            'sellerRequest' => $sellerRequest,
            'sellerOngoingRequest' => $sellerOngoingRequest,
            'sellerCompletedRequest' => $sellerCompletedRequest,
            'buyerAccountRequest' => $buyerAccountRequest,
            'buyerRequest' => $buyerRequest,
            'buyerOngoingRequest' => $buyerOngoingRequest,
            'buyerCompletedRequest' => $buyerCompletedRequest,
            'buyerGraphData' => json_encode($gdata),
            'sellerGraphData' => json_encode($sdata),
            'inventoryProduct' => $inventoryProduct,
            'inventoryProductseller' => $inventoryProductseller,
            'inventoryProductbuyer' => $inventoryProductbuyer,
            'inventoryDelieveredProducts' => $inventoryDelieveredProducts
         ]
      );
   }
}
