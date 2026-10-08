<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\User;
use App\Seller;
use Carbon\Carbon;
use Exception;
use Illuminate\Validation\Rule;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class LoginController extends Controller
{

    //function to login both user and seller on the basis of user type seller=>1,user=>2
    public function login(Request $request)
    {
        // dd($request->all());

        $data = $request->validate([
            'user_type' => ['required', Rule::in([SELLER, BUYER])],
            'mobile_no' => 'required|numeric|digits:10|regex:/^[6789]\d{9}$/'
        ]);

        try {
            if ($request->user_type == SELLER) {

                $seller = Seller::where('mobile_no', $request->mobile_no)->first();
                if ($seller) {
                    if ($seller->status == 0) {
                        return response()->json([
                            'status' => 401,
                            'message' => 'Your Account is inactive'
                        ], 200);
                    }
                    if ($seller->is_deleted == 1) {
                        return response()->json([
                            'status' => 402,
                            'message' => 'Your Account is deleted.Please contact to admin.'
                        ], 200);
                    }
                    if ($seller->image) $seller->image = url($seller->image);
                    $resultToken =  $seller->createToken('');
                    $token = $resultToken->token;
                    $token->save();
                    $seller->access_token = $resultToken->accessToken;
                    $seller->token_type = 'Bearer';
                    $seller->expire_at = Carbon::parse($resultToken->token->expires_at)->toDateTimeString();

                    return res_success('Success', $seller);
                }
                return res_failed(trans('message.invalid'));
            } elseif ($request->user_type == BUYER) {

                $user = User::where('mobile_no', $data['mobile_no'])->first();
                if ($user) {
                    if ($user->status == 0) {
                        return res_failed(trans('Your Account is inactive'));
                    }
                if ($user->is_deleted == 1) {
                        return response()->json([
                            'status' => 400,
                            'message' => 'Your Account is deleted.Please contact to admin.'

                        ], 200);
                    }
                    if ($user->image) $user->image = url($user->image);
                    $resultToken =  $user->createToken('');
                    $token = $resultToken->token;
                    $token->save();
                    $user->access_token = $resultToken->accessToken;
                    $user->token_type = 'Bearer';
                    $user->expire_at = Carbon::parse($resultToken->token->expires_at)->toDateTimeString();

                    return res_success('Success', $user);
                }
                return res_failed(trans('message.invalid'));
            }
            return res_failed(trans('message.tryAgain'));
        } catch (Exception $x) {
            echo "<pre>"; print_r($x->getMessage()); die;
            return res_failed($x->getMessage());
        }
    }


    public function signup(Request $request)
    {


        if ($request->user_type == SELLER) {

            $rule = [
                'user_type' => ['required', Rule::in([SELLER, BUYER])],
                'mobile_no' => 'required|numeric|unique:sellers|unique:users|digits:10|regex:/^[6789]\d{9}$/',
                'email' => 'required|email|max:64|unique:sellers',
                'name' => 'required',
                'company_name' => 'required',
                // 'company_name' => 'required|unique:sellers|unique:users',
                'business_type' => 'required',
                'pan_no' => 'nullable',
                'gst_no' => 'nullable',
                'device_token' =>  'nullable|string|max:255',
                'image'     =>  'nullable|image|mimes:jpeg,jpg,png|max:2048',
                'latitude' => 'required',
                'longitude' => 'required',
                'city' => 'nullable|string',
                'state' => 'nullable|string',
                'address'   => 'nullable|string',
                'pincode'   => 'nullable|numeric'
            ];
        } elseif ($request->user_type == BUYER) {
            $rule = [
                'user_type' => ['required', Rule::in([SELLER, BUYER])],
                'mobile_no' => 'required|numeric|unique:users|unique:sellers|digits:10|regex:/^[6789]\d{9}$/',
                'email' => 'required|email|max:64|unique:users',
                'name' => 'required',
                'company_name' => 'required',
                // 'company_name' => 'required|unique:users|unique:sellers',
                'business_type' => 'required',
                'pan_no' => 'nullable',
                'gst_no' => 'nullable',
                'device_token' =>  'nullable|string|max:255',
                'image'     =>  'nullable|image|mimes:jpeg,jpg,png|max:2048',
                'latitude' => 'required',
                'longitude' => 'required',
                'city' => 'nullable|string',
                'state' => 'nullable|string',
                'address'   => 'nullable|string',
                'pincode'   => 'nullable|numeric'
            ];
        } else {
            $rule = [
                'user_type' => ['required', Rule::in([SELLER, BUYER])],
            ];
        }

        $data = $request->validate($rule);
        try {
            //after trail period

            // $data['status'] = INACTIVE;
            // $data['account_type'] = ACTIVE;

            //during trail period
            $data['status'] = ACTIVE;
            $data['account_type'] = ACTIVE;

            $data['credit_option'] = INACTIVE;
            if ($request->user_type == SELLER) {
                if ($request->file('image')) {
                    $image = $request->image;
                    $name = time() . $image->getClientOriginalName();
                    $destination_path = "profile";
                    $path = $image->storeAs($destination_path, $name, 'public');
                    $data['image'] = Storage::url($path);
                }
                $seller = Seller::create($data);
                $chat_id = strtotime('now') . $seller->id;
                Seller::where('id', $seller->id)->update(['chat_id' => $chat_id]);
                $resultToken =  $seller->createToken('');
                $token = $resultToken->token;
                $token->save();
                $seller->access_token = $resultToken->accessToken;
                $seller->token_type = 'Bearer';
                $seller->expire_at = Carbon::parse($resultToken->token->expires_at)->toDateTimeString();
                // sendMail($request->email, 'Seller', $request->name);
                return res_success(trans('message.success'), $seller);
            } elseif ($request->user_type == BUYER) {
                if ($request->file('image')) {
                    $image = $request->image;
                    $name = time() . $image->getClientOriginalName();
                    $destination_path = "profile";
                    $path = $image->storeAs($destination_path, $name, 'public');
                    $data['image'] = Storage::url($path);
                }
                $user = User::create($data);
                $chat_id = strtotime('now') . $user->id;
                User::where('id', $user->id)->update(['chat_id' => $chat_id]);
                $resultToken =  $user->createToken('');
                $token = $resultToken->token;
                $token->save();
                $user->access_token = $resultToken->accessToken;
                $user->token_type = 'Bearer';
                $user->expire_at = Carbon::parse($resultToken->token->expires_at)->toDateTimeString();
                // sendMail($request->email, 'Buyer', $request->name);
                return res_success(trans('message.success'), $user);
            }
        } catch (Exception $ex) {
            return res_exception($ex->getMessage());
        }
    }


    // Deactivate and Delete account

    public function deleteAccount(Request $request)
    {

        try {
            if ($request->user_type == SELLER) {

                $seller = Seller::where('id', $request->id)->first();
                // dd($seller);
                // $seller = Seller::where('mobile_no', $request->mobile_no)->first();
                $exist = \App\Request::
                    // where('request_id', $request->request_id)
                    where('user_id', $seller->id)
                    ->where('user_type', 1)
                    // ->whereIn('request_type', 2)
                    ->first();
                if ($exist) {
                    return res_failed(trans('Account deletion request could not complete at this moment.  '));
                } else {
                    $seller = Seller::where('id', $request->id)->delete();
                    return res_success('Seller Deleted Successfully');
                }
            } elseif ($request->user_type == BUYER) {

                $user = User::where('id', $request->id)->first();
                // dd($user);
                $exist = \App\Request::
                    // where('request_id', $request->request_id)
                    where('user_id', $user->id)
                    ->where('user_type', 2)
                    // ->whereIn('request_type', 2)
                    ->first();
                if ($exist) {
                    return res_failed(trans('Account deletion request could not complete at this moment.  '));
                } else {
                    $user = User::where('id', $request->id)->delete();
                    return res_success('Buyer Deleted Successfully');
                }
                return res_failed(trans('message.invalid'));
            }
            return res_failed(trans('message.tryAgain'));
        } catch (Exception $x) {

            return res_failed($x->getMessage());
        }
    }
}
