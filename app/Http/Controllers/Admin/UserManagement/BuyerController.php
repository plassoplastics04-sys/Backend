<?php

namespace App\Http\Controllers\Admin\UserManagement;

use App\Admin;
use App\Exports\SellerOrderExport;
use App\Exports\UsersExport;
use App\Http\Controllers\Controller;
use App\Model\BuyerAccountLog;
use App\Model\Order;
use App\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class BuyerController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            try {
                $search = $request->search;
                $vendors = User::where('account_type', 1)
                    ->where(function ($query) use ($search) {
                        $query->where('name', 'LIKE', '%' . $search . '%');
                        $query->orWhere('email', 'LIKE', '%' . $search . '%');
                        $query->orWhere('company_name', 'LIKE', '%' . $search . '%');
                        $query->orWhere('mobile_no', 'LIKE', '%' . $search . '%');
                    });
                if ($request->from_date) {
                    $vendors = $vendors->whereDate('created_at', '>=', Carbon::parse($request->from_date));
                }
                if ($request->to_date) {
                    $vendors = $vendors->whereDate('created_at', '<=', Carbon::parse($request->to_date));
                }
                if ($request->status) {
                    $vendors = $vendors->where('status', $request->status);
                }


                $vendors = $vendors->orderBy('id', 'DESC')->with('accountLog.actionTakenBy')->paginate(ITEM_PER_PAGE);



                foreach ($vendors as $key => $item) {

                    $admin = Admin::where('id', Auth::user()->id)->with('role')->first();
                    $vendors[$key]->isAdmin = $admin->role->role_name == 'admin' ? 1 : 0;
                    $vendors[$key]->created_on = $item->created_at->format('d M Y');
                }

                $count = User::where('status', '!=', INACTIVE)->count();
                return response()->json(['data' => $vendors, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }
        return view('admin.user-management.buyer.buyer');
    }




    public function buyerProfile($buyerId)
    {
        $buyerDetails = User::where('id', $buyerId)->first();

        return view('admin.offlinePartner-management.buyer.buyer_profile', ['buyerDetails' => $buyerDetails]);
    }


    public function getBuyerOrder(Request $request)
    {
        // $buyerOrder = Order::where('user_id', $request->buyerId)
        //     ->with('product.scrapType', 'product.scrapTypeColor', 'product.quantityUnit:id,unit_name')
        //     ->with('scrapType:id,scrap_type_name', 'scrapTypeColor:id,color_name', 'quantityUnit:id,unit_name')
        //     ->paginate(ITEM_PER_PAGE);
        $search = $request->search;
        $buyerOrder = \App\Request::where('user_id', $request->buyerId)->where('user_type', 2)->whereHas('user', function ($query) use ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%');
            $query->orWhere('email', 'LIKE', '%' . $search . '%');
            $query->orWhere('company_name', 'LIKE', '%' . $search . '%');
        })
            ->with('seller', 'quantityUnit:id,unit_name', 'details.scrapType', 'details.scrapForm')
            ->paginate(ITEM_PER_PAGE);
        foreach ($buyerOrder as $key => $value) {
            $value->requested_on = dateFormat($value->created_at);
            $value->completed_on = $value->completed_on ? dateFormat($value->completed_on) : '';
        }
        $count = \App\Request::where('user_id', $request->buyerId)->where('user_type', 2)->count();

        return response()->json(['data' => $buyerOrder, 'count' => $count], SUCCESS);
    }

    public function getBuyerOrderDetails($buyerOrderId)
    {
        $orderDetails = \App\Request::where('id', $buyerOrderId)->with('requestImages', 'quantityUnit:id,unit_name','details.scrapType')->first();


        return view('admin.user-management.buyer.buyer_product_details', ['productDetails' => $orderDetails, 'profileUrl' => url('/admin/user-management/buyer/profile/' . $orderDetails->user_id)]);
    }

    //export buyer order
    public function exportOrders($sellerId)
    {

        $sellerOrder = \App\Request::where('user_id', $sellerId)->where('user_type', 2)->with('user', 'quantityUnit:id,unit_name', 'details.scrapType', 'details.scrapForm')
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


    public function addBuyer()
    {
        return view('admin.user-management.buyer.add-buyer');
    }

    public function saveBuyer(Request $request)
    {
        $valid = $request->validate([
            'mobile_no' => 'required|numeric|unique:users|unique:sellers|digits:10|regex:/^[6789]\d{9}$/',
            'email' => 'required|email|max:64|unique:users',
            'name' => 'required',
            'company_name' => 'required',
            'business_type' => 'required',
            'pan_no' => 'nullable|unique:users',
            'gst_no' => 'nullable|unique:users',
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
            $valid['user_type'] = BUYER;
            $valid['account_type'] = 0;
            $valid['status'] = ACTIVE;
            $user = User::create($valid);
            $chat_id = strtotime('now') . $user->id;
            User::where('id', $user->id)->update(['chat_id' => $chat_id]);
            $insert = [
                'user_id' => $user->id,
                'admin_id' => Auth::user()->id,
                'action_type' => 3,
                'reason' => $request->reason
            ];
            BuyerAccountLog::create($insert);
            if ($user) {
                sendMail($request->email, 'Buyer', $request->name);

                return redirect()->route('usermanagement.buyer')->with(['message' => 'Buyer added successfully !', 'type' => 'success']);
            }
            return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
        }
    }

    // Edit Buyer Details

    public function editBuyer($buyerId)
    {
        $buyerDetails  = User::where('id', $buyerId)->with(['accountLog' => function ($query) {
            $query->latest()->first();
        }])->first();
        // dd($buyerDetails);
        return view('admin.user-management.buyer.edit-buyer', ['buyerDetails' => $buyerDetails]);
    }

    public function saveEditBuyer(Request $request)
    {
        //dd($request->all());
        $user  = User::find($request->id);
        //dd($user);
        $valid = $request->validate([
            'mobile_no' => 'required|numeric|digits:10|regex:/^[6789]\d{9}$/',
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
            $user->update([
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
            if ($user) {
                return redirect()->route('usermanagement.buyer')->with(['message' => ' Updated successfully !', 'type' => 'success']);
            }
        }
    }


    public function buyerExport()
    {
        $buyer = User::select(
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
        )->get();

        $arr = [];
        $i = 1;
        foreach ($buyer as $key => $value) {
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

        return Excel::download(new UsersExport($arr), 'buyer.xlsx');
    }



    public function changeRequestStatus(Request $request) //accept or reject request of the seller and buyer  
    {



        if ($request->user_type == BUYER) {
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
                    'account_type' => 0,
                ];
            }
            if ($request->request_type == INACTIVE) {
                $update = [
                    'status' => $request->request_type,
                    'updated_at' => Carbon::now(),
                ];
            }

            if (User::where('id', $request->id)->update($update)) {

                $insert = [
                    'user_id' => $request->id,
                    'admin_id' => Auth::user()->id,
                    'action_type' => $request->request_type,
                    'reason' => $request->reason
                ];
                BuyerAccountLog::create($insert);


                $message = 'Request' . ($request->request_type == ACTIVE ? ' Accepted ' : ($request->request_type == INACTIVE ? ' Inactive ' : ' Rejected ')) . 'successfully !';

                return redirect()->back()->with(['message' => $message, 'type' => 'success']);
            }
            return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
        }
    }
}
