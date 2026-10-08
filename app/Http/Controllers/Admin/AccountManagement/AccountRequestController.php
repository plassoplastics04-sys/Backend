<?php

namespace App\Http\Controllers\Admin\AccountManagement;

use App\Exports\BuyerNewAccountExport;
use App\Exports\SellerNewAccountExport;
use App\Http\Controllers\Controller;
use App\Model\BuyerAccountLog;
use App\Model\PlassoState;
use App\Model\SellerAccountLog;
use App\Seller;
use App\User;

use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class AccountRequestController extends Controller
{
    public function getNewSellerAccountRequest(Request $request)
    {
        if ($request->ajax()) {
            try {
                $search = $request->search;
                $sellers = Seller::where('status', INACTIVE)
                    ->where('account_type', 1)
                    ->where(function ($query) use ($search) {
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


                $sellers = $sellers->orderBy('id', 'DESC')->paginate(ITEM_PER_PAGE);



                foreach ($sellers as $key => $item) {

                    $sellers[$key]->created_on = $item->created_at->format('d M Y');
                }

                $count = Seller::where('status', INACTIVE)->count();
                return response()->json(['data' => $sellers, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }
        $states = PlassoState::get();
        return view('admin.account-request.seller.new-user', ['states' => $states]);
    }


    public function getNewBuyerAccountRequest(Request $request)
    {
        if ($request->ajax()) {

            try {
                $search = $request->search;
                $users = User::where('status', INACTIVE)
                    ->where('account_type', 1)
                    ->where(function ($query) use ($search) {
                        $query->where('name', 'LIKE', '%' . $search . '%');
                        $query->orWhere('email', 'LIKE', '%' . $search . '%');
                        $query->orWhere('company_name', 'LIKE', '%' . $search . '%');
                    });
                if ($request->from_date) {
                    $users = $users->whereDate('created_at', '>=', Carbon::parse($request->from_date));
                }
                if ($request->to_date) {
                    $users = $users->whereDate('created_at', '<=', Carbon::parse($request->to_date));
                }
                if ($request->state_id) {
                    $users = $users->where('plasso_state_id', $request->state_id);
                }
                if ($request->city_id) {
                    $users = $users->where('plasso_city_id', $request->city_id);
                }

                $users = $users->orderBy('id', 'DESC')->paginate(10);



                foreach ($users as $key => $item) {

                    $users[$key]->created_on = $item->created_at->format('d M Y');
                }

                $count = User::where('status', INACTIVE)->count();
                return response()->json(['data' => $users, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }
        $states = PlassoState::get();
        return view('admin.account-request.buyer.new-user', ['states' => $states]);
    }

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
        } elseif ($request->user_type == BUYER) {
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
                    'account_type'  =>0,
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

    public function sellerDetails($seller_id)
    {
        $sellerData = Seller::where('id', $seller_id)->first();

        return view('admin.account-request.seller.details', ['sellerData' => $sellerData]);
    }
    public function buyerDetails($buyer_id)
    {
        $buyerData = User::where('id', $buyer_id)->first();

        return view('admin.account-request.buyer.details', ['buyerData' => $buyerData]);
    }



    //export seller account request data
    public function sellerExport()
    {
        $seller = Seller::where('status', INACTIVE)
            ->where('account_type',0 )->select(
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

        return Excel::download(new SellerNewAccountExport($arr), 'new seller account request.xlsx');
    }


    //export buyer account request data
    public function buyerExport()
    {
        $buyer = User::where('status', INACTIVE)
            ->where('account_type', 1)->select(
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

        return Excel::download(new BuyerNewAccountExport($arr), 'new buyer account request.xlsx');
    }
}
