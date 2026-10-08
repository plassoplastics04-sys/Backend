<?php

namespace App\Http\Controllers\Api\v2\User;

use App\Http\Controllers\Controller;
use App\Model\BuyerQuery;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactUsController extends Controller
{

    // For Swagger Method For contactUs

    /**
     * @OA\Post(
     *     path="/plasso-plastic/api/v2/user/contact-us/",
     *   @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *         ),
     *     tags={"Buyer / User"},
     *     summary="contact-us",
     *     description="Multiple status values can be provided with comma separated string",
     *     security={{"bearerAuth":{}}},
     *            @OA\Parameter(
     *         name="query",
     *         in="query",
     *         description="Enter your Query",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     operationId="contactUs",
     *            @OA\Parameter(
     *         name="call_opted",
     *         in="query",
     *         description="Enter Call opted value (must 0 be or 1)",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *             type="integer",
     *         )
     *     ),
     * 
     * )
     */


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
                $valid['call_opted_time'] = $request->call_opted_time ? Carbon::parse($request->call_opted_time)->format('Y-m-d h:i:s') : null;
                BuyerQuery::create($valid);
                return res_success('Your query submitted successfully !');
            }
        } catch (Exception $ex) {
            return res_success($ex->getMessage());
        }
    }
}
