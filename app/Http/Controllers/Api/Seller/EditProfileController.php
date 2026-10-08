<?php

namespace App\Http\Controllers\Api\Seller;

use App\Http\Controllers\Controller;
use App\SellerEditProfile;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class EditProfileController extends Controller
{
    public function editProfile(Request $request)
    {

        $seller = Auth::user();
        $editRequest = SellerEditProfile::where('seller_id', $seller->id)->get();
        if ($editRequest) {
            foreach ($editRequest as $re) {
                if ($re->status == INACTIVE) {
                    //if request already submitted
                    return res_success('Already requested', ['status' => 1]);
                }
            }
        }       
       
        $valid = $request->validate([
            'image' =>  'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'name' => 'required|string',
            'email' => 'required|string',
            'pan_no' => 'nullable|string',
            'gst_no' => 'nullable|string',
            'company_name' => 'required|string',
            'mobile_no' => 'required'
        ]);

        try {

            if ($request->file('image')) {
                $image = $request->image;
                $name =  $name = time() . $image->getClientOriginalName();


                $destination_path = "profile";
                $path = $image->storeAs($destination_path, $name, 'public');

                $valid['image'] = Storage::url($path);
            }
            $valid['seller_id'] = $seller->id;
            $res = SellerEditProfile::create($valid);

            if ($res) {
                sendFCM('Edit request submitted successfully !',$seller);
                return res_success('Edit request submitted successfully !');
            }
        } catch (Exception $ex) {
            return res_exception($ex->getMessage());
        }
    }

    public function getProfile()
    {
        $seller = Auth::user();

        return res_success('success', $seller);
    }
}
