<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Model\BuyerQuery;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactUsController extends Controller
{
    public function contactUs(Request $request)
    {
        $valid = $request->validate([
            'query' => 'required|string',
            'call_opted' => 'required',
            'call_opted_time' => 'nullable',
            

        ]);

        try {

            if ($valid) {
                $buyer = Auth::user();
                $valid['user_id'] = $buyer->id;
                $valid['name'] = $buyer->name;
                $valid['email'] = $buyer->email;
                $valid['mobile_no'] = $buyer->mobile_no;
                $valid['call_opted_time']=$request->call_opted_time?Carbon::parse($request->call_opted_time)->format('Y-m-d h:i:s'):null;              
                BuyerQuery::create($valid);
                return res_success('Your query submitted successfully !');
            }
        } catch (Exception $ex) {
            return res_success($ex->getMessage());
        }
    }
}
