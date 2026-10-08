<?php

namespace App\Http\Controllers\Admin\BadgeManagement;

use App\Http\Controllers\Controller;
use App\Seller;
use App\SellerAllotedBadge;
use App\SellerBadge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SellerBadgeController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $allotedBadge = SellerAllotedBadge::with('seller','badge')->paginate(ITEM_PER_PAGE);
            $count = SellerAllotedBadge::count();
            return response()->json(['data' => $allotedBadge, 'count' => $count], SUCCESS);
        }
        return view('admin.badge-management.seller.list');
    }


    public function badge(Request $request)
    {
        if ($request->ajax()) {
            $sellerBadge = SellerBadge::paginate(ITEM_PER_PAGE);
            $count = SellerBadge::count();
            return response()->json(['data' => $sellerBadge, 'count' => $count], SUCCESS);
        }

        return view('admin.badge-management.seller.badge');
    }

    public function badgeSave(Request $request)
    {


        $valid = $request->validate([
            'badge_name' => 'required|unique:seller_badges',
            'file' => 'required|mimes:png,jpg,jpeg',
            'description' => 'required',
            'rating' => 'required'
        ]);
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $name = time() . $file->getClientOriginalName();
            $destination_path = "seller_badge";
            $path = $request->file('file')->storeAs($destination_path, $name, 'public');
            $valid['logo'] = Storage::url($path);
            $valid['added_by'] = Auth::user()->id;
            $res = SellerBadge::create($valid);
            if ($res) {
                return redirect()->back()->with(['message' => 'Badge added successfully !', 'type' => 'success']);
            }
            return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
        }
    }


    public function alloteBadge()
    {
        $seller = Seller::get();
        $sellerBadge = SellerBadge::get();


        return view('admin.badge-management.seller.set-badge', ['seller' => $seller, 'sellerBadge' => $sellerBadge]);
    }

    public function alloteBadgeSave(Request $request)
    {
        $valid = $request->validate([
            'seller_id' => 'required|unique:seller_alloted_badges',
            'seller_badge_id' => 'required'
        ], [
            'seller_id.required' => 'Please select seller',
            'seller_badge_id.required' => 'Please select badge',
            'seller_id.unique' => 'Seller alredy have badge',

        ]);

        $valid['alloted_by'] = Auth::user()->id;

        $res =  SellerAllotedBadge::create($valid);

        Seller::where('id',$request->seller_id)->update(['credit_option'=>1]);

        if ($res) {
            return redirect()->route('seller.badge')->with(['message' => 'Badge alloted successfully !', 'type' => 'success']);
        }
        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
    }
}
