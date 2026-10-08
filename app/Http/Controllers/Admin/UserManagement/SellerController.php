<?php

namespace App\Http\Controllers\Admin\UserManagement;

use App\Admin;
use App\Exports\SellerOrderExport;
use App\Exports\SellersExport;
use App\Http\Controllers\Controller;
use App\Model\Order;
use App\Model\Product;
use App\Model\SellerAccountLog;
use App\Model\SellerProduct;
use App\Seller;

use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class SellerController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            try {
                $search = $request->search;
                $sellers = Seller::where('account_type', 1)
                    ->where(function ($query) use ($search) {
                        $query->where('name', 'LIKE', '%' . $search . '%');
                        $query->orWhere('email', 'LIKE', '%' . $search . '%');
                        $query->orWhere('company_name', 'LIKE', '%' . $search . '%');
                        $query->orWhere('mobile_no', 'LIKE', '%' . $search . '%');
                    });
                if ($request->from_date) {
                    $sellers = $sellers->whereDate('created_at', '>=', Carbon::parse($request->from_date));
                }
                if ($request->to_date) {
                    $sellers = $sellers->whereDate('created_at', '<=', Carbon::parse($request->to_date));
                }
                if ($request->status) {
                    $sellers = $sellers->where('status', $request->status);
                }


                $sellers = $sellers->orderBy('id', 'DESC')->with('accountLog.actionTakenBy')->paginate(10);



                foreach ($sellers as $key => $item) {
                    $admin = Admin::where('id', Auth::user()->id)->with('role')->first();
                    $sellers[$key]->created_on = $item->created_at->format('d M Y');
                    $sellers[$key]->isAdmin = $admin->role->role_name == 'admin' ? 1 : 0;
                }

                $count = Seller::where('account_type', 0)->count();
                return response()->json(['data' => $sellers, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }
        return view('admin.user-management.seller.seller');
    }

    public function sellerProfile($sellerId)
    {
        $sellerDetails = Seller::where('id', $sellerId)->first();

        return view('admin.user-management.seller.seller_profile', ['sellerDetails' => $sellerDetails]);
    }

    //export seller order
    public function exportOrders($sellerId)
    {

        $sellerOrder = \App\Request::where('user_id', $sellerId)->where('user_type', 1)->with('seller', 'quantityUnit:id,unit_name', 'details.scrapType', 'details.scrapForm')
            ->get();
        foreach ($sellerOrder as $key => $value) {
            $value->requested_on = dateFormat($value->created_at);
            $value->completed_on = $value->completed_on ? dateFormat($value->completed_on) : '';
        }

        $arr = [];
        $i = 1;
        foreach ($sellerOrder as $key => $value) {
            $arr[$key]['serial_no'] = $i++;
            $arr[$key]['requested_on'] = dateFormat($value->created_at);
            $arr[$key]['completed_on'] = $value->completed_on ? dateFormat($value->completed_on) : 'Yet not complete';
            $arr[$key]['scrap_type'] = $value->details->scrapType->scrap_type_name;
            $arr[$key]['scrap_color'] = $value->details->scrap_color;
            $arr[$key]['price'] = $value->price;
            $arr[$key]['quantity'] = $value->quantity;
            $arr[$key]['quantity_unit'] = $value->quantityUnit->unit_name;
        }

        return Excel::download(new SellerOrderExport($arr), 'Orders.xlsx');
    }

    // Edit Profile

    public function editSeller($sellerId)
    {
        $sellerDetails  = Seller::where('id', $sellerId)->with(['accountLog' => function ($query) {
            $query->latest()->first();
        }])->first();
        //dd($sellerDetails);
        return view('admin.user-management.seller.edit_seller', ['sellerDetails' => $sellerDetails]);
    }


    // Function for save details Edit Seller

    public function saveEditSeller(Request $request)
    {
        $seller  = Seller::find($request->id);
        //dd($seller);
        $valid = $request->validate([
            'mobile_no' => 'required|numeric|   digits:10|regex:/^[6789]\d{9}$/',
            'email' => 'required|email|max:64',
            'name' => 'required',
            'company_name' => 'required',
            'business_type' => 'required',
            'pan_no' => 'nullable',
            'gst_no' => 'nullable',
            'reason' => 'required|string',
            'latitude' => 'required',
            'longitude' => 'required',
            'city' => 'nullable|string',
            'state' => 'nullable|string',
            'address'   => 'nullable|string',
            'pincode'   => 'required|numeric'
        ], [
            'latitude.required' => 'Please select location again !'
        ]);

        if ($valid) {
            $seller->update([
                'mobile_no' => $request->mobile_no,
                'email' => $request->email,
                'name' => $request->name,
                'comapny_name' => $request->company_name,
                'business_type' => $request->business_type,
                'pan_no' => $request->pan_no,
                'gst_no' => $request->gst_no,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'city' => $request->city,
                'state' => $request->state,
                'address' => $request->address,
                'pincode' => $request->pincode,
                'reason' => $request->reason
            ]);
            if ($seller) {
                return redirect()->route('usermanagement.seller')->with(['message' => 'Seller Updated successfully !', 'type' => 'success']);
            }
        }
    }


    public function getSellerOrder(Request $request)
    {
        $search = $request->search;
        $sellerOrder = \App\Request::where('user_id', $request->sellerId)->where('user_type', 1)->whereHas('seller', function ($query) use ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%');
            $query->orWhere('email', 'LIKE', '%' . $search . '%');
            $query->orWhere('company_name', 'LIKE', '%' . $search . '%');
        })
            ->with('seller', 'quantityUnit:id,unit_name', 'details.scrapType', 'details.scrapForm')
            ->paginate(ITEM_PER_PAGE);


        // $sellerOrder = \App\Request::where('user_id', $request->sellerId)
        //     ->with('seller', 'quantityUnit:id,unit_name', 'details.scrapType', 'details.scrapForm')
        // ->with('scrapType:id,scrap_type_name', 'scrapTypeColor:id,color_name', 'quantityUnit:id,unit_name')
        foreach ($sellerOrder as $key => $value) {
            $value->requested_on = dateFormat($value->created_at);
            $value->completed_on = $value->completed_on ? dateFormat($value->completed_on) : '';
        }
        $count = \App\Request::where('user_id', $request->sellerId)->count();

        return response()->json(['data' => $sellerOrder, 'count' => $count], SUCCESS);
    }


    public function getSellerOrderDetails($sellerProductId)
    {
        $productDetails = \App\Request::where('id', $sellerProductId)->with('requestImages', 'details.scrapType')->first();


        return view('admin.user-management.seller.seller_product_details', ['productDetails' => $productDetails, 'profileUrl' => url('/admin/user-management/seller/profile/' . $productDetails->user_id)]);
    }


    public function addSeller()
    {
        return view('admin.user-management.seller.add-seller');
    }

    public function saveSeller(Request $request)
    {
        $valid = $request->validate([
            'mobile_no' => 'required|numeric|unique:sellers|unique:users|digits:10|regex:/^[6789]\d{9}$/',
            'email' => 'required|email|max:64|unique:sellers',
            'name' => 'required',
            'company_name' => 'required',
            'business_type' => 'required',
            'pan_no' => 'nullable|unique:sellers',
            'gst_no' => 'nullable|unique:sellers',
            'reason' => 'required|string',
            'latitude' => 'required',
            'longitude' => 'required',
            'city' => 'nullable|string',
            'state' => 'nullable|string',
            'address'   => 'nullable|string',
            'pincode'   => 'required|numeric'
        ], [
            'latitude.required' => 'Please select location again !'
        ]);

        if ($valid) {
            $valid['user_type'] = SELLER;
            $valid['account_type'] = 0;
            $valid['status'] = ACTIVE;
            $seller = Seller::create($valid);
            $chat_id = strtotime('now') . $seller->id;
            Seller::where('id', $seller->id)->update(['chat_id' => $chat_id]);
            $insert = [
                'seller_id' => $seller->id,
                'admin_id' => Auth::user()->id,
                'action_type' => 3,
                'reason' => $request->reason
            ];
            SellerAccountLog::create($insert);
            sendMail($request->email, 'Seller', $request->name);
            if ($seller) {
                return redirect()->route('usermanagement.seller')->with(['message' => 'Seller added successfully !', 'type' => 'success']);
            }
            return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
        }
    }





    public function sellerExport()
    {
        $seller = Seller::select(
            'name',
            'email',
            'company_name',
            'mobile_no',
            'image',
            'pan_no',
            'gst_no',
            'latitude',
            'longitude',
            'state',
            'city',
            'address',
            'pincode',
            'created_at'
        )->where('account_type', 1)->get();

        $arr = [];
        $i = 1;
        foreach ($seller as $key => $value) {
            $arr[$key]['serial_no'] = $i++;
            $arr[$key]['name'] = $value->name;
            $arr[$key]['email'] = $value->email;
            $arr[$key]['company_name'] = $value->company_name;
            $arr[$key]['mobile_no'] = $value->mobile_no;
            $arr[$key]['image'] = $value->image;
            $arr[$key]['pan_no'] = $value->pan_no;
            $arr[$key]['gst_no'] = $value->gst_no;
            $arr[$key]['latitude'] = $value->latitude;
            $arr[$key]['longitude'] = $value->longitude;
            $arr[$key]['state'] = $value->state;
            $arr[$key]['city'] = $value->city;
            $arr[$key]['address'] = $value->address;
            $arr[$key]['pincode'] = $value->pincode;
            $arr[$key]['created_at'] = dateTimeFormat($value->created_at);
        }

        return Excel::download(new SellersExport($arr), 'seller.xlsx');
    }




    //change seller status
    public function changeRequestStatus(Request $request) //accept or reject request of the seller and buyer  
    {


        //user_type 1=>seller & 2=>buyer
        if ($request->user_type == SELLER) {
            if ($request->request_type == ACTIVE) {
                $update = [
                    'status' => $request->request_type,
                    'accepted_at' => Carbon::now(),
                    'account_type' => 0
                ];
            }
            if ($request->request_type == REJECTED) {
                $update = [
                    'status' => $request->request_type,
                    'rejected_at' => Carbon::now(),
                ];
            }
            if ($request->request_type == INACTIVE) {
                $update = [
                    'status' => $request->request_type,
                    'updated_at' => Carbon::now(),
                ];
            }


            if (Seller::where('id', $request->id)->update($update)) {

                $insert = [
                    'seller_id' => $request->id,
                    'admin_id' => Auth::user()->id,
                    'action_type' => $request->request_type,
                    'reason' => $request->reason
                ];
                SellerAccountLog::create($insert);


                $message = 'Request' . ($request->request_type == ACTIVE ? ' Accepted ' : ($request->request_type == INACTIVE ? ' Inactive ' : ' Rejected ')) . 'successfully !';


                return redirect()->back()->with(['message' => $message, 'type' => 'success']);
            }
            return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
        }
    }
}
