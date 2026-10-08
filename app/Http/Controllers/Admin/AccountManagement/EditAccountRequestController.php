<?php

namespace App\Http\Controllers\Admin\AccountManagement;

use App\BuyerEditProfile;
use App\Exports\BuyerExistingAccountExport;
use App\Exports\SellerExistingAccountExport;
use App\Http\Controllers\Controller;
use App\Seller;
use App\SellerEditProfile;
use App\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class EditAccountRequestController extends Controller
{
    public function getExistingSellerAccountRequest(Request $request)
    {
        if ($request->ajax()) {
            try {
                $search = $request->search;
                $sellers = SellerEditProfile::where(function ($query) use ($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%');
                    $query->orWhere('email', 'LIKE', '%' . $search . '%');
                    $query->orWhere('company_name', 'LIKE', '%' . $search . '%');
                })->orWhereHas('seller', function ($query) use ($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%');
                    $query->orWhere('email', 'LIKE', '%' . $search . '%');
                    $query->orWhere('company_name', 'LIKE', '%' . $search . '%');
                });
                if ($request->from_date) {
                    $sellers = $sellers->whereDate('created_at', '>=', Carbon::parse($request->from_date));
                }
                if ($request->to_date) {
                    $sellers = $sellers->whereDate('created_at', '<=', Carbon::parse($request->to_date));
                }
                $sellers = $sellers->with('seller')->orderBy('id', 'DESC')->paginate(ITEM_PER_PAGE);
                foreach ($sellers as $key => $item) {

                    $sellers[$key]->created_on = $item->created_at->format('d M Y');
                }
                $count = SellerEditProfile::count();
                return response()->json(['data' => $sellers, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }
        return view('admin.account-request.seller.existing-user');
    }

    public function existingSellerAccountRequestDetails($id)
    {
        $seller = SellerEditProfile::where('id', $id)->with('seller','actionTakenBy')->first();

        
        return view('admin.account-request.seller.existing-user-details', ['seller' => $seller, 'id' => $id]);
    }


    public function verify(Request $request)
    {

        if ($request->user_type == SELLER) {
            $sellerId = SellerEditProfile::where('id', $request->id)->first();
            $seller = Seller::where('id', $sellerId->seller_id)->first();
            if ($request->reject) {
                SellerEditProfile::where('id', $request->id)->update(['rejected_at' => Carbon::now(), 'reason' => $request->reason, 'status' => REJECTED,'action_taken_by'=>Auth::user()->id]);
                sendFCM('Edit Profile request rejected !', $seller);
                return redirect()->route('account.request.seller.existing')->with(['message' => 'Edit Profile request rejected !', 'type' => 'success']);
            }
            if ($request->accept) {
                $data = SellerEditProfile::where('id', $request->id)->first();
                $update = [
                    'name' => $data->name,
                    'email' => $data->email,
                    'pan_no' => $data->pan_no,
                    'gst_no' => $data->gst_no,
                    'company_name' => $data->company_name
                ];

                if ($data->image != '' && $data->image != null) {
                    $update['image'] = $data->image;
                }
                $res = Seller::where('id', $data->seller_id)->update($update);
                SellerEditProfile::where('id', $request->id)->update(['accepted_at' => Carbon::now(), 'reason' => $request->reason, 'status' => ACTIVE,'action_taken_by'=>Auth::user()->id]);
                if ($res) {
                    sendFCM('Profile updated successfully !', $seller);
                    return redirect()->route('account.request.seller.existing')->with(['message' => 'Profile updated successfully !', 'type' => 'success']);
                }
                return redirect()->route('account.request.seller.existing')->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
            }
        }
        if ($request->user_type == BUYER) {
            $userId = BuyerEditProfile::where('id', $request->id)->first();
            $user = User::where('id', $userId->user_id)->first();
            if ($request->reject) {
                BuyerEditProfile::where('id', $request->id)->update(['rejected_at' => Carbon::now(), 'reason' => $request->reason, 'status' => REJECTED,'action_taken_by'=>Auth::user()->id]);
                sendFCM('Edit Profile request rejected  !', $user);

                return redirect()->route('account.request.buyer.existing')->with(['message' => 'Edit Profile request rejected  !', 'type' => 'success']);
            }
            if ($request->accept) {
                $data = BuyerEditProfile::where('id', $request->id)->first();

                $update = [
                    'name' => $data->name,
                    'email' => $data->email,
                    'pan_no' => $data->pan_no,
                    'gst_no' => $data->gst_no,
                    'company_name' => $data->company_name
                ];

                if ($data->image != '' && $data->image != null) {
                    $update['image'] = $data->image;
                }
                $res = User::where('id', $data->user_id)->update($update);
                BuyerEditProfile::where('id', $request->id)->update(['accepted_at' => Carbon::now(), 'reason' => $request->reason, 'status' => ACTIVE,'action_taken_by'=>Auth::user()->id]);
                if ($res) {
                    sendFCM('Profile updated successfully !', $user);

                    return redirect()->route('account.request.buyer.existing')->with(['message' => 'Profile updated successfully !', 'type' => 'success']);
                }
                return redirect()->route('account.request.buyer.existing')->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
            }
        }
    }






    //function to show edit profile request for buyer's list
    public function getExistingBuyerAccountRequest(Request $request)
    {
        if ($request->ajax()) {
            try {
                $search = $request->search;
                $buyers = BuyerEditProfile::where(function ($query) use ($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%');
                    $query->orWhere('email', 'LIKE', '%' . $search . '%');
                    $query->orWhere('company_name', 'LIKE', '%' . $search . '%');
                })->orWhereHas('user', function ($query) use ($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%');
                    $query->orWhere('email', 'LIKE', '%' . $search . '%');
                    $query->orWhere('company_name', 'LIKE', '%' . $search . '%');
                });
                if ($request->from_date) {
                    $buyers = $buyers->whereDate('created_at', '>=', Carbon::parse($request->from_date));
                }
                if ($request->to_date) {
                    $buyers = $buyers->whereDate('created_at', '<=', Carbon::parse($request->to_date));
                }
                $buyers = $buyers->with('user')->orderBy('id', 'DESC')->paginate(ITEM_PER_PAGE);
                foreach ($buyers as $key => $item) {

                    $buyers[$key]->created_on = $item->created_at->format('d M Y');
                }
                $count = BuyerEditProfile::count();
                return response()->json(['data' => $buyers, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }
        return view('admin.account-request.buyer.existing-user');
    }

    //function to show edit profile  request details for buyer
    public function existingBuyerAccountRequestDetails($id)
    {

        $buyer = BuyerEditProfile::where('id', $id)->with('user','actionTakenBy')->first();
        return view('admin.account-request.buyer.existing-user-details', ['buyer' => $buyer, 'id' => $id]);
    }



     //export seller account request data
     public function sellerExport()
     {
         $seller = SellerEditProfile::get();
 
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
             $arr[$key]['status'] = $value->status==0?'Pending':($value->status==1?'Approved':'Rejected');

            
             $arr[$key]['created_at'] = dateTimeFormat($value->created_at);
         }
 
         return Excel::download(new SellerExistingAccountExport($arr), 'Existing seller account request.xlsx');
     }
 
 
     //export buyer account request data
     public function buyerExport()
     {
         $buyer = BuyerEditProfile::get();
 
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
             $arr[$key]['status'] = $value->status==0?'Pending':($value->status==1?'Approved':'Rejected');

             $arr[$key]['created_at'] = dateTimeFormat($value->created_at);
         }
 
         return Excel::download(new BuyerExistingAccountExport($arr), 'Existing buyer account request.xlsx');
     }
}
