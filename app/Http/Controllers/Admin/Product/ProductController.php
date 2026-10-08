<?php

namespace App\Http\Controllers\Admin\Product;

use App\Admin;
use App\Exports\ProductExport;
use App\Http\Controllers\Controller;
use App\Model\Product;
use App\Model\ProductImage;
use App\Model\ProductLog;
use App\Model\SellerProduct;
use Carbon\Carbon;
use Exception;
use App\RequestDetail;
use App\RequestImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {


            try {
                $search = $request->search;
                $products = \App\Request::whereHas('admin', function ($query) use ($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%');
                    $query->orWhere('email', 'LIKE', '%' . $search . '%');
                });
                if ($request->from_date) {
                    $products = $products->whereDate('created_at', '>=', Carbon::parse($request->from_date));
                }
                if ($request->to_date) {
                    $products = $products->whereDate('created_at', '<=', Carbon::parse($request->to_date));
                }

                $products = $products->where('user_type', 3)->where('request_type', 1)->orderBy('id', 'DESC')->with('admin', 'details.scrapType', 'details.scrapForm', 'quantityUnit:id,unit_name', 'productLog.actionTakenBy')->paginate(ITEM_PER_PAGE);

                foreach ($products as $key => $item) {
                    $products[$key]->created_on = $item->created_at->format('d M Y');
                    $admin = Admin::where('id', Auth::user()->id)->with('role')->first();
                    $products[$key]->isAdmin = $admin->role->role_name == 'admin' ? 1 : 0;
                }

                $count = \App\Request::where('user_type', 3)->where('request_type', 1)->count();
                return response()->json(['data' => $products, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }

        return view('admin.product.product');
    }


    public function changeStatus(Request $request)
    {
        $res =  \App\Request::where('id', $request->productId)->update(['status' => $request->changeStatus]);
        if ($res) {
            $insert = [
                'request_id' =>  $request->productId,
                'admin_id' => Auth::user()->id,
                'action_type' => $request->changeStatus,
                'reason' => $request->reason
            ];
            ProductLog::create($insert);
            return redirect()->back()->with(['message' => ' Product  status changed  successfully !', 'type' => 'success']);
        }


        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
    }

    public function details($productId)
    {
        $productDetails = \App\Request::where('id', $productId)
            ->with('admin', 'requestImages', 'details.scrapType', 'details.scrapForm', 'quantityUnit:id,unit_name', 'productLog.actionTakenBy')
            ->first();
        //dd($productDetails);
        return view('admin.product.details', ['productDetails' => $productDetails]);
    }

    public function newProduct()
    {

        return view('admin.product.add-product');
    }

    public function addNewProduct(Request $request)
    {

        // $valid = $request->validate([
        //     'requested_to' => 'required|numeric',
        //     'scrap_type_id' => 'required|exists:scrap_types,id',
        //     'scrap_color' => 'required|string',
        //     'supply_type' => 'required|string',
        //     'application' => 'required',
        //     'quantity' => 'required|numeric',
        //     'quantity_unit_id' => 'required|numeric',
        //     'wash_type' => 'required|integer',
        //     'moisture' => 'required_if:wash_type,1|nullable',
        //     'shortage' => 'required_if:wash_type,0|nullable',
        //     'price' => 'required',
        //     'additional_information' => 'nullable',
        //     "images"  => 'required',
        //     "validity" => 'required|date',
        //     "latitude" => 'required',
        //     "longitude" => 'required',
        //     "product_code" => 'required'

        // ], [
        //     "latitude.required" => "Please select valid location !",
        //     "quantity_unit_id.required" => "Please select quantity unit",
        //     "wash_type.integer" => "Please select wash type"
        // ]);

        try {
            $user = Auth::user();
            $requestData = [
                'requested_to' => $request->requested_to,
                'user_id' => Auth::user()->id,
                'user_type' => 3,
                'request_type' => 1,
                'quantity' => $request->quantity,
                'remaining_quantity' => $request->quantity,
                'quantity_unit_id' => $request->quantity_unit_id,
                'validity' => sqlDateFormat($request->validity),
                'request_status' => 7,
                'latitude' => 13.31,
                'longitude' => 44.123,
                'price' => $request->price,
                'plasso_price' => $request->price,
                'product_code' => $request->product_code

            ];

            if ($request->requested_to == 1) {
                $requestData['final_price_seller'] = $request->price;
            } elseif ($request->requested_to == 2) {
                $requestData['final_price_buyer'] = $request->price;
            }

            DB::beginTransaction();
            $createRequest = \App\Request::create($requestData);
            if ($createRequest) {

                $requestDetailsData = [

                    'request_id' => $createRequest->id,
                    'scrap_color' => $request->scrap_color,
                    'scrap_type_id' => $request->scrap_type_id,
                    'scrap_form_id' => $request->scrap_form_id,
                    'supply_type' => $request->supply_type,
                    'wash_type' => $request->wash_type,
                    'moisture' => $request->moisture,
                    'shortage' => $request->shortage,
                    'application' => $request->application,
                    'additional_information' => $request->additional_information,
                     'latitude' => 13.31,
                'longitude' => 44.123,
                    'state' => $request->state,
                    'city' => $request->city,
                    'address' => $request->address,
                    'pincode' => $request->pincode ?? 281001,
                ];

                RequestDetail::create($requestDetailsData);

                foreach ($request->images as $image) {
                    $name = time() . $image->getClientOriginalName();
                    $destination_path = "product";
                    $path = $image->storeAs($destination_path . '/' . $user->id, $name, 'public');
                    $insert['request_id'] = $createRequest->id;
                    $insert['image'] = Storage::url($path);
                    $res = RequestImage::create($insert);
                }

                $insert = [
                    'request_id' =>   $createRequest->id,
                    'admin_id' => Auth::user()->id,
                    'action_type' => 3, //add
                    'reason' => 'Product added by ' . Auth::user()->name
                ];
                ProductLog::create($insert);
                sendFCM(trans('message.requestAdded'), $user);
                DB::commit();
                // return res_success(trans('message.requestAdded'));

                return redirect()->route('product')->with(['message' => 'Product added successfully !', 'type' => 'success']);
            }
        } catch (Exception $ex) {
            DB::rollBack();
            return res_exception($ex->getMessage());
        }
        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
    }




    public function changeValidity(Request $request)
    {
        $request->validate([
            'validity' => 'required',
            'reason' => 'required|string'
        ]);
        $product = Product::where('id', $request->productId)->first();
        if ($request->validity != '' && $product->update(['validity' => sqlDateFormat($request->validity)])) {
            $insert = [
                'product_id' => $request->productId,
                'admin_id' => Auth::user()->id,
                'action_type' => 4,
                'reason' => $request->reason
            ];
            ProductLog::create($insert);

            SellerProduct::where('id', $product->seller_product_id)->update(['validity' => sqlDateFormat($request->validity)]);
            return redirect()->back()->with(['message' => 'Validity changed successfully !', 'type' => 'success']);
        }
        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
    }

    //export product data
    public function export()
    {
        $product = \App\Request::where('user_type', 3)->where('request_type', 1)->with('quantityUnit:id,unit_name', 'details.scrapType', 'details.scrapForm')->get();

        // $product = Product::with('seller', 'scrapType', 'admin', 'quantityUnit:id,unit_name')->get();
        // $product = \App\Request::with('details.scrapType', 'details.scrapForm', 'quantityUnit:id,unit_name')->get();
        // $product = \App\Request::with('scrapType', 'admin', 'quantityUnit:id,unit_name')->get();
        // dd($product);
        $arr = [];
        $i = 1;
        foreach ($product as $key => $value) {
            $arr[$key]['serial_no'] = $i++;
            $arr[$key]['name'] = 'Admin';
            // $arr[$key]['email'] = $value->seller ? $value->seller->email : $value->admin->email;
            $arr[$key]['company_name'] = 'Plasso Plastic';
            // $arr[$key]['mobile_no'] = $value->seller ? $value->seller->mobile_no : $value->admin->mobile_no;
            $arr[$key]['scrap_form'] =  $value->details->scrapForm->scrap_form_name;
            $arr[$key]['scrap_type'] =  $value->details->scrapType->scrap_type_name;
            $arr[$key]['scrap_color'] = $value->details->scrap_color;
            $arr[$key]['application'] = $value->details->application ?? '';
            $arr[$key]['quantity'] = $value->quantity ?? '';
            // $arr[$key]['available_quantity'] = $value->available_quantity ?? '';
            // $arr[$key]['sold_quantity'] = $value->sold_quantity ?? '';
            $arr[$key]['unit'] = $value->quantityUnit ? $value->quantityUnit->unit_name : '';
            // $arr[$key]['product_status'] = $value->sale_status == 0 ? 'Available' : 'Sold';
            $arr[$key]['created_at'] = dateTimeFormat($value->created_at);
        }

        return Excel::download(new  ProductExport($arr), 'Product.xlsx');
    }
}
