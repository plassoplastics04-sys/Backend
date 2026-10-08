<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Model\Application;
use App\Model\Cms;
use App\Model\Faq;
use App\User;
use App\Seller;
use App\Model\HelpSupport;
use App\Model\QuantityUnit;
use App\Model\ScrapForm;
use App\Model\ScrapType;
use App\Model\ScrapTypeColor;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MasterController extends Controller
{

  // For Swagger Method For getScrapType

  /**
   * @OA\Get(
   *     path="/plasso-plastic/api/v2/scrap-type/",
   *   @OA\Response(
   *          response=200,
   *          description="Successful operation",
   *         ),
   *     tags={"Master Api ( These Api's doesn't required any type of Authentication)"},
   *     summary="scrap-type",
   *     description="Multiple status values can be provided with comma separated string",
   * )
   */

  public function getScrapType()
  {
    $scrapType = ScrapType::select('id', 'scrap_type_name', 'description')->where('status', ACTIVE)->with('scrapTypeImage')->get();

    return res_success('success', $scrapType);
  }

  // For Swagger Method For getScrapForm

  /**
   * @OA\Get(
   *     path="/plasso-plastic/api/v2/scrap-form/",
   *   @OA\Response(
   *          response=200,
   *          description="Successful operation",
   *         ),
   *     tags={"Master Api ( These Api's doesn't required any type of Authentication)"},
   *     summary="scrap-form",
   *     description="Multiple status values can be provided with comma separated string",
   * )
   */


  // Get Scrap Form 

  public function getScrapForm()
  {
    $scrapForm = ScrapForm::select('id', 'scrap_form_name', 'description')->where('status', ACTIVE)->get();

    return res_success('success', $scrapForm);
  }

  public function getScrapTypeColor()
  {
    $scrapTypeColor = ScrapTypeColor::select('id', 'color_name')->get();
    return res_success('success', $scrapTypeColor);
  }


  // For Swagger Method For getApplication

  /**
   * @OA\Get(
   *     path="/plasso-plastic/api/v2/application/",
   *   @OA\Response(
   *          response=200,
   *          description="Successful operation",
   *         ),
   *     tags={"Master Api ( These Api's doesn't required any type of Authentication)"},
   *     summary="application",
   *     description="Multiple status values can be provided with comma separated string",
   * )
   */

  public function getApplication()
  {
    $applications = Application::select('id', 'application_name')->get();
    return res_success('success', $applications);
  }

  public function cms(Request $request)
  {
    try {

      $cms = Cms::select('content', 'updated_at')->where('user_type', $request->user_type)->where('type', $request->content_type)->first();
      if ($cms) {
        $cms->updated_on = $cms->updated_at ? dateFormat($cms->updated_at) : '';
      }
      return res_success('success', $cms);
    } catch (Exception $ex) {
      return res_exception($ex->getMessage());
    }
  }

  public function faq(Request $request)
  {
    try {
      $search = $request->search;
      $faq = Faq::select('question', 'answer', 'updated_at')->where('user_type', $request->user_type)
        ->where(function ($query) use ($search) {
          $query->where('question', 'LIKE', '%' . $search . '%');
        })->orderBy('updated_at', 'desc')->paginate(ITEM_PER_PAGE);

      return res_success('success', $faq);
    } catch (Exception $ex) {
      return res_exception($ex->getMessage());
    }
  }

  // For Swagger Method For helpSupport

  /**
   * @OA\Get(
   *     path="/plasso-plastic/api/v2/help-support/",
   *   @OA\Response(
   *          response=200,
   *          description="Successful operation",
   *         ),
   *     tags={"Master Api ( These Api's doesn't required any type of Authentication)"},
   *     summary="help-support",
   *     description="Multiple status values can be provided with comma separated string",
   * )
   */

  public function helpSupport()
  {
    try {

      $help = HelpSupport::select('mobile_no', 'email')->first();

      return res_success('help & support', $help);
    } catch (Exception $ex) {
      return res_exception($ex->getMessage());
    }
  }

  // For Swagger Method For getQuantityUnit

  /**
   * @OA\Get(
   *     path="/plasso-plastic/api/v2/quantity-unit/",
   *   @OA\Response(
   *          response=200,
   *          description="Successful operation",
   *         ),
   *     tags={"Master Api ( These Api's doesn't required any type of Authentication)"},
   *     summary="quantity-unit",
   *     description="Multiple status values can be provided with comma separated string",
   * )
   */

  public function getQuantityUnit()
  {
    try {

      $quantityUnit = QuantityUnit::select('id', 'unit_name')->get();

      return res_success('Quantity Unit', $quantityUnit);
    } catch (Exception $ex) {
      return res_exception($ex->getMessage());
    }
  }


  public function appVersion(Request $request)
  {

    try {

      $appVersion = DB::table('app_versions')->select('id', 'app_version', 'app_type', 'force_update')->where('app_type', $request->app_type)->first();
      return res_success('App version', $appVersion);
    } catch (Exception $ex) {
      return res_exception($ex->getMessage());
    }
  }

  // Mobile No. Verification For Seller And Buyer

  public function moblieVerification(Request $request)
  {
    $data = $request->validate([
      'mobile_no' => 'required',
      'user_type' => 'required|in:1,2'      // 1---> seller  2---> buyer
    ]);
    try {
      if ($request->user_type == 1) {
        $seller = Seller::where('mobile_no', $request->mobile_no)->first();
        if ($seller) {
          return res(200, 'Mobile number found. Please login.', []);
        } else {
          $user = User::where('mobile_no', $request->mobile_no)->first();
          if (!$user) {
            return res(201, 'Please sign in.', []);
          } else {
            return res(403, 'Mobile number already exists in buyer. Please login as buyer.', []);
          }
        }
      }
      if ($request->user_type == 2) {
        $user = User::where('mobile_no', $request->mobile_no)->first();
        if ($user) {
          return res(200, 'Mobile number found. Please login.', []);
        } else {
          $seller = Seller::where('mobile_no', $request->mobile_no)->first();
          if (!$seller) {
            return res(201, 'Please sign in.', []);
          } else {
            return res(403, 'Mobile number already exists in Seller. Please login as Seller.', []);
          }
        }
      }
    } catch (Exception $x) {

      return res_failed($x->getMessage());
    }
  }

    public function sendOtp(Request $request)
  {
    try{
      $otp = rand(1231, 7879);
    $mobile = $request->country_code . $request->mobile_no;

     if ($request->user_type == SELLER) {

                $seller = Seller::where('mobile_no', $request->mobile_no)->first();
// dd($seller);
                if ($seller && ($seller->is_deleted == 1)) {
                        return response()->json([
                            'status' => 402,
                            'message' => 'Your Account is deleted.Please contact to admin.'
                        ], 200);
                    }
              }
    elseif ($request->user_type == BUYER) {
// dd(2);
                $user = User::where('mobile_no', $request->mobile_no)->first();
                if ($user && ($user->is_deleted == 1)) {
                        return response()->json([
                            'status' => 402,
                            'message' => 'Your Account is deleted.Please contact to admin.'
                        ], 200);
                    }
              }

            $curl = curl_init();
             $url = "https://control.msg91.com/api/v5/otp?template_id=65e98a3bd6fc050a5273ed72&mobile=" . $mobile . "&otp=" . $otp . "&otp_length=4";

            curl_setopt_array($curl, array(
              CURLOPT_URL => $url,
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_ENCODING => '',
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 0,
              CURLOPT_FOLLOWLOCATION => true,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => 'POST',
              CURLOPT_POSTFIELDS =>'{"Param1":"1234"}',
              CURLOPT_HTTPHEADER => array(
                'accept: application/json',
                'authkey: 354845Aow10wRem60a23c06P1',
                'content-type: application/json',
                'Cookie: PHPSESSID=bde5ojltd2n5oaccmajdmavgo1'
              ),
            ));

            $response = curl_exec($curl);

            curl_close($curl);
            //echo $response; 

           
            if ($url) {
            // file_get_contents($url); //for debugging
            // return $otp;
          return res(200, 'Otp send successfully.', []);

        } else {
            echo "Failure";
        }
    }
    catch (Exception $x) {

      return res_failed($x->getMessage());
    }
  }

  public function verifyOtp(Request $request)
  {
      $data = $request->validate([
      'mobile_no' => 'required',
      'otp' => 'required'     
    ]);
    $mobile = $request->mobile_no;
    $otp = $request->otp;
    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => 'https://control.msg91.com/api/v5/otp/verify?otp=' . $otp . '&mobile=' . $mobile,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'GET',
      CURLOPT_HTTPHEADER => array(
                'accept: application/json',
                'authkey: 354845Aow10wRem60a23c06P1',
                'content-type: application/json',
                'Cookie: PHPSESSID=bde5ojltd2n5oaccmajdmavgo1'
              ),
    ));

    $response = curl_exec($curl);
    $responseData = json_decode($response, true);
    curl_close($curl);
    if($responseData['type'] == "success"){
          return res(200, $responseData['message'], []);

    }else{
            return res(403, $responseData['message'], []);
      
    }
    // echo $response;
  }
}
