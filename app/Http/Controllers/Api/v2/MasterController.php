<?php

namespace App\Http\Controllers\Api\v2;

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
  public function getScrapType()
  {
    $scrapType = ScrapType::select('id', 'scrap_type_name', 'description')->where('status', ACTIVE)->with('scrapTypeImage')->get();

    return res_success('success', $scrapType);
  }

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



  public function helpSupport()
  {
    try {

      $help = HelpSupport::select('mobile_no', 'email')->first();

      return res_success('help & support', $help);
    } catch (Exception $ex) {
      return res_exception($ex->getMessage());
    }
  }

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
     
        $appVersion = DB::table('app_versions')->select('id', 'app_version', 'app_type', 'force_update')->where('app_type',$request->app_type)->first();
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
}
