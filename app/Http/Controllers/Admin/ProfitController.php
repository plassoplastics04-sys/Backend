<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\Profit;
use Exception;
use Illuminate\Http\Request;

class ProfitController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            try {
                $search = $request->search;

                $profit = Profit::where('status', ACTIVE);
                $profit = $profit->orderBy('id', 'DESC')->paginate(ITEM_PER_PAGE);
                foreach ($profit as $key => $item) {

                    $profit[$key]->created_on = $item->created_at->format('d M Y');
                }
                $count = Profit::count();
                return response()->json(['data' =>  $profit, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }

        return view('admin.credit-management.profit');
    }

    public function addProfit(Request $request)
    {



        if ($request->profit_id != 'null') {
            $valid = $request->validate([
                'profit_amount' => 'required'
            ]);
            $res = Profit::where('id', $request->profit_id)->update($valid);


            if ($res) {
                return redirect()->back()->with(['message' => 'Profit updated successfully !', 'type' => 'success']);
            }
            return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
        } else {


            $profit = Profit::where('rating', $request->rating)->first();

           
            
            if ($profit && $request->profit_id=='null') {
                return redirect()->back()->with(['message' => 'Profit already exist with this rating !', 'type' => 'failed']);
            }
            $vali = $request->validate([
                'rating' => 'required',
                'profit_amount' => 'required'
            ]);
            
            $res = Profit::create($vali);
            if ($res) {
                return redirect()->back()->with(['message' => 'Profit added successfully !', 'type' => 'success']);
            }
            return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
        }
    }
}
