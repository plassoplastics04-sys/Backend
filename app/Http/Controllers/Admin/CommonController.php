<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\PlassoCity;
use App\Seller;
use App\User;
use Illuminate\Http\Request;

class CommonController extends Controller
{
    public function getCity(Request $request)
    {

        $cities = PlassoCity::where('plasso_state_id', $request->state_id)->get();
        return response()->json(['data' => $cities, 'status' => SUCCESS]);
    }

    public function getUsers(Request $request)
    {
        if ($request->user_type == 1) {
            $users = Seller::select('id', 'name')->where('status', 1)->where('account_type', 1)->get();
        } else {
            $users = User::select('id', 'name')->where('status', 1)->where('account_type', 1)->get();
        }
        return response()->json(['data' => $users, 'status' => SUCCESS]);
    }
}
