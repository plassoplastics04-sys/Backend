<?php

namespace App\Http\Controllers\Admin\OfflinePartnerManagement;

use App\Admin;
use App\Exports\SellersExport;
use App\Http\Controllers\Controller;
use App\Model\Order;
use App\Model\Product;
use Illuminate\Http\Request;
use App\OfflineSeller;
use App\OfflineSellerAccountLog;
use App\Model\SellerProduct;
use App\Seller;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class SellerController extends Controller
{
    //
    public function index(Request $request)
    {
        if ($request->ajax()) {
            try {
                $search = $request->search;
                $sellers = Seller::where('account_type', 0)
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
                //return $sellers;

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


        return view('admin.offlinePartner-management.seller.offline-seller');
    }

    public function addOfflineSeller()
    {
        return view('admin.offlinePartner-management.seller.add-offline-seller');
    }

    public function saveOfflineSeller(Request $request)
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

        //dd($valid);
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
            OfflineSellerAccountLog::create($insert);
            // sendMail($request->email, 'Seller', $request->name);
            if ($seller) {
                return redirect()->route('offlinepartnermanagement.seller')->with(['message' => 'Seller added successfully !', 'type' => 'success']);
            }
            return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
        }
    }

    public function OfflineSellerExport()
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
        )->where('account_type', 0)->get();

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

        return Excel::download(new SellersExport($arr), 'OfflineSeller.xlsx');
    }

    // EDit Offline Seller
    public function offlineEditSeller($sellerId)
    {
        $sellerDetails  = Seller::where('id', $sellerId)->with(['accountLog' => function ($query) {
            $query->latest()->first();
        }])->first();
        //dd($sellerDetails);
        return view('admin.offlinePartner-management.seller.edit_seller', ['sellerDetails' => $sellerDetails]);
    }
}
