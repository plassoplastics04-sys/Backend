<?php

namespace App\Http\Controllers\Api\Seller;

use App\Http\Controllers\Controller;
use App\Model\Query;
use App\Model\SellerQuery;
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
                $seller = Auth::user();
                $valid['seller_id'] = $seller->id;
                $valid['name'] = $seller->name;
                $valid['email'] = $seller->email;
                $valid['mobile_no'] = $seller->mobile_no;
                $valid['call_opted_time']=$request->call_opted_time?Carbon::parse($request->call_opted_time)->format('Y-m-d h:i:s'):null;              


                SellerQuery::create($valid);
                return res_success('Your query submitted successfully !');
            }
        } catch (Exception $ex) {
            return res_success($ex->getMessage());
        }
    }
}
