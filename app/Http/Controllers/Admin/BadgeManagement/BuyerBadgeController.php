<?php

namespace App\Http\Controllers\Admin\BadgeManagement;

use App\BuyerAllotedBadge;
use App\BuyerBadge;
use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BuyerBadgeController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $allotedBadge = BuyerAllotedBadge::with('buyer','badge')->paginate(ITEM_PER_PAGE);
            $count = BuyerAllotedBadge::count();
            return response()->json(['data' => $allotedBadge, 'count' => $count], SUCCESS);
        }
        return view('admin.badge-management.buyer.list');
    }


    public function badge(Request $request)
    {
        if ($request->ajax()) {
            $buyerBadge = BuyerBadge::paginate(ITEM_PER_PAGE);
            $count = BuyerBadge::count();
            return response()->json(['data' => $buyerBadge, 'count' => $count], SUCCESS);
        }

        return view('admin.badge-management.buyer.badge');
    }

    public function badgeSave(Request $request)
    {


        $valid = $request->validate([
            'badge_name' => 'required|unique:buyer_badges',
            'file' => 'required|mimes:png,jpg,jpeg',
            'description' => 'required',
            'rating' => 'required'
        ]);
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $name = time() . $file->getClientOriginalName();
            $destination_path = "buyer_badge";
            $path = $request->file('file')->storeAs($destination_path, $name, 'public');
            $valid['logo'] = Storage::url($path);
            $valid['added_by'] = Auth::user()->id;
            $res = BuyerBadge::create($valid);
            if ($res) {
                return redirect()->back()->with(['message' => 'Badge added successfully !', 'type' => 'success']);
            }
            return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
        }
    }


    public function alloteBadge()
    {
        $buyer = User::get();
        $buyerBadge = BuyerBadge::get();


        return view('admin.badge-management.buyer.set-badge', ['buyer' => $buyer, 'buyerBadge' => $buyerBadge]);
    }

    public function alloteBadgeSave(Request $request)
    {
        $valid = $request->validate([
            'user_id' => 'required|unique:buyer_alloted_badges',
            'buyer_badge_id' => 'required'
        ], [
            'user_id.required' => 'Please select buyer',
            'buyer_badge_id.required' => 'Please select badge',
            'user_id.unique' => 'Buyer alredy have badge',

        ]);

        $valid['alloted_by'] = Auth::user()->id;

        $res =  BuyerAllotedBadge::create($valid);

        User::where('id',$request->user_id)->update(['credit_option'=>1]);

        if ($res) {
            return redirect()->route('buyer.badge')->with(['message' => 'Badge alloted successfully !', 'type' => 'success']);
        }
        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
    }
}
