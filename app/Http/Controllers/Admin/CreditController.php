<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\Credit;
use Exception;
use Illuminate\Http\Request;

class CreditController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            try {
                $search = $request->search;

                $credit = Credit::where('status', ACTIVE);
                $credit = $credit->orderBy('id', 'DESC')->paginate(ITEM_PER_PAGE);
                foreach ($credit as $key => $item) {

                    $credit[$key]->created_on = $item->created_at->format('d M Y');
                }
                $count = Credit::count();
                return response()->json(['data' =>  $credit, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }

        return view('admin.credit-management.credit');
    }

    public function addCredit(Request $request)
    {



        if ($request->credit_id != 'null') {
            $valid = $request->validate([
                'credit_amount' => 'required'
            ]);
            $res = Credit::where('id', $request->credit_id)->update($valid);


            if ($res) {
                return redirect()->back()->with(['message' => 'Credit updated successfully !', 'type' => 'success']);
            }
            return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
        } else {


            $credit = Credit::where('rating', $request->rating)->first();

           
            
            if ($credit && $request->credit_id=='null') {
                return redirect()->back()->with(['message' => 'Credit already exist with this rating !', 'type' => 'failed']);
            }
            $vali = $request->validate([
                'rating' => 'required',
                'credit_amount' => 'required'
            ]);

            $res = Credit::create($vali);
            if ($res) {
                return redirect()->back()->with(['message' => 'Credit added successfully !', 'type' => 'success']);
            }
            return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
        }
    }
}
