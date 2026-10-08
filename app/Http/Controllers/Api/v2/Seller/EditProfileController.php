<?php

namespace App\Http\Controllers\Api\v2\Seller;

use App\Http\Controllers\Controller;
use App\SellerEditProfile;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class EditProfileController extends Controller
{


    /**
     * @OA\Post(
     *     path="/plasso-plastic/api/v2/seller/edit-profile/",
     *   @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *         ),
     *     tags={"Seller"},
     *     summary="Edit Profile Buyer",
     *     description="Multiple status values can be provided with comma separated string",
     *     security={{"bearerAuth":{}}},
     
     *     operationId="editProfile_seller",
     *     @OA\Parameter(
     *         name="name",
     *         in="query",
     *         description="Enter Name",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *            
     *             type="string",
     *            
     *         )
     *     ),
     *      @OA\Parameter(
     *         name="email",
     *         in="query",
     *         description="Enter email id (must containing @ and . )",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *            
     *             type="string",
     *            
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="company_name",
     *         in="query",
     *         description="Enter Company Name",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *            
     *             type="string",
     *            
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="pan_no",
     *         in="query",
     *         description="Enter Pan No.",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *            
     *             type="string",
     *            
     *         )
     *     ),
      *     @OA\Parameter(
     *         name="gst_no",
     *         in="query",
     *         description="Enter GST No.",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *            
     *             type="string",
     *            
     *         )
     *     ),
     *            @OA\Parameter(
     *         name="mobile_no",
     *         in="query",
     *         description="Enter the mobile no. in proper format (must be 10 digits)",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *            
     *             type="integer",
     *            
     *         )
     *     ),
     *        @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     description="Image to upload",
     *                     property="item_image",
     *                     type="file",
     *                ),
     *             )
     *         )
     *     ),
     * 
     * )
     */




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

    // For Swagger Method For get-profile

    /**
     * @OA\Get(
     *     path="/plasso-plastic/api/v2/seller/get-profile/",
     *   @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *         ),
     *     tags={"Seller"},
     *     summary="get-profile_seller",
     *     description="Multiple status values can be provided with comma separated string",
     *     security={{"bearerAuth":{}}}, 
     * )
     */

    public function getProfile()
    {
        $seller = Auth::user();

        return res_success('success', $seller);
    }
}
