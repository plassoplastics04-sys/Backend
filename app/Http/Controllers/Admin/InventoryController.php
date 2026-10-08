<?php

namespace App\Http\Controllers\Admin;

use App\Admin;
use App\Http\Controllers\Controller;
use App\InventoryLog;
use App\Model\ProductLog;
use App\RequestDetail;
use App\RequestImage;
use App\SelectedUser;
use App\Seller;
use App\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use App\Model\ScrapType;    
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class InventoryController extends Controller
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


                if ($request->scrapType) {
                    $x = $request->scrapType;
                    $products = $products->whereHas('details', function ($q) use ($x) {
                        $q->where('scrap_type_id', $x);
                    });
                }

                if ($request->scrapForm) {
                    $x = $request->scrapForm;
                    $products = $products->whereHas('details', function ($q) use ($x) {
                        $q->where('scrap_form_id', $x);
                    });
                }

                if ($request->application) {
                    $x = $request->application;
                    $products = $products->whereHas('details', function ($q) use ($x) {
                        $q->where('application', $x);
                    });
                }


                $products = $products->where('user_type', 3)
                    ->where('request_type', 1)
                    ->where('status', 1)
                    ->orderBy('id', 'DESC')
                    ->with('admin', 'details.scrapType', 'details.scrapForm', 'quantityUnit:id,unit_name', 'inventoryLog.actionTakenBy')
                    ->paginate(ITEM_PER_PAGE);

                foreach ($products as $key => $item) {
                    $products[$key]->created_on = $item->created_at->format('d M Y');
                    $admin = Admin::where('id', Auth::user()->id)->with('role')->first();
                    $products[$key]->isAdmin = $admin->role->role_name == 'admin' ? 1 : 0;
                    $products[$key]->is_seen = \App\Request::where('request_id', $item->id)->where('is_seen', 0)->count();
                   $products[$key]->requestCount = \App\Request::where('request_id', $item->id)->count();
                }
                // dd($products);
                $count = \App\Request::where('user_type', 3)->where('request_type', 1)->where('status', 1)->count();
                return response()->json(['data' => $products, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }
        // return redirect()->back();
        return view('admin.inventory.inventory');
    }
   public function respondedIndex(Request $request)
    {
       if ($request->ajax()) {


            try {
                $search = $request->search;
                $products = \App\Request::where('user_type', 2)->where('request_type', 2)->where('isProcess', 1)->whereHas('user', function ($query) use ($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%');
                    $query->orWhere('email', 'LIKE', '%' . $search . '%');
                    $query->orWhere('company_name', 'LIKE', '%' . $search . '%');
                });
                if ($request->from_date) {
                    $products = $products->whereDate('created_at', '>=', Carbon::parse($request->from_date));
                }
                if ($request->to_date) {
                    $products = $products->whereDate('created_at', '<=', Carbon::parse($request->to_date));
                }

                if ($request->scrapType) {
                    $x = $request->scrapType;
                    $products = $products->whereHas('details', function ($q) use ($x) {
                        $q->where('scrap_type_id', $x);
                    });
                }

                if ($request->scrapForm) {
                    $x = $request->scrapForm;
                    $products = $products->whereHas('details', function ($q) use ($x) {
                        $q->where('scrap_form_id', $x);
                    });
                }

                if ($request->application) {
                    $x = $request->application;
                    $products = $products->whereHas('details', function ($q) use ($x) {
                        $q->where('application', $x);
                    });
                }

                $products = $products->orderBy('id', 'DESC')->with('user', 'quantityUnit:id,unit_name', 'details.scrapType', 'details.scrapForm')->paginate(ITEM_PER_PAGE);

                 

                foreach ($products as $key => $item) {
                    $products[$key]->created_on = date('Y-m-d', strtotime($item->created_at));
                    $admin = Admin::where('id', Auth::user()->id)->with('role')->first();
                    $products[$key]->isAdmin = $admin->role->role_name == 'admin' ? 1 : 0;
                    $products[$key]->product_code1 = \App\Request::where('id', $item->request_id)->first();
                }

                $count = \App\Request::where('user_type', 2)->where('isProcess', 1)->where('request_type', 2)->count();

                return response()->json(['data' => $products, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }
        $scrapType = ScrapType::get();
        return view('admin.inventory.repondedInventory', ['scrapType' => $scrapType]);
    }
    public function inProcessIndex(Request $request)
    {
          if ($request->ajax()) {
            try {
                $search = $request->search;
                $products = \App\Request::where('user_type', 2)->where('request_type', 2)->where("request_status","!=",10)->where('isProcess', 2)->whereHas('user', function ($query) use ($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%');
                    $query->orWhere('email', 'LIKE', '%' . $search . '%');
                    $query->orWhere('company_name', 'LIKE', '%' . $search . '%');
                });
                if ($request->from_date) {
                    $products = $products->whereDate('created_at', '>=', Carbon::parse($request->from_date));
                }
                if ($request->to_date) {
                    $products = $products->whereDate('created_at', '<=', Carbon::parse($request->to_date));
                }

                if ($request->scrapType) {
                    $x = $request->scrapType;
                    $products = $products->whereHas('details', function ($q) use ($x) {
                        $q->where('scrap_type_id', $x);
                    });
                }

                if ($request->scrapForm) {
                    $x = $request->scrapForm;
                    $products = $products->whereHas('details', function ($q) use ($x) {
                        $q->where('scrap_form_id', $x);
                    });
                }

                if ($request->application) {
                    $x = $request->application;
                    $products = $products->whereHas('details', function ($q) use ($x) {
                        $q->where('application', $x);
                    });
                }

                $products = $products->orderBy('id', 'DESC')->with('user', 'quantityUnit:id,unit_name', 'details.scrapType', 'details.scrapForm')->paginate(ITEM_PER_PAGE);

                 

                foreach ($products as $key => $item) {

                    $products[$key]->created_on = date('Y-m-d', strtotime($item->created_at));
                    $admin = Admin::where('id', Auth::user()->id)->with('role')->first();
                    $products[$key]->isAdmin = $admin->role->role_name == 'admin' ? 1 : 0;
                    $products[$key]->product_code1 = \App\Request::where('id', $item->request_id)->first();
                    
                }

                $count = \App\Request::where('user_type', 2)->where('isProcess', 2)->where('request_type', 2)->count();

                return response()->json(['data' => $products, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }
        $scrapType = ScrapType::get();
        return view('admin.inventory.inProcessInventory', ['scrapType' => $scrapType]);
        }

        
    
    public function changeStatus(Request $request)
    {

        if (!$request->user_type && !$request->selected_users) {
            $res =  \App\Request::where('id', $request->productId)->update(['post_status' => $request->changeStatus, 'is_price_visible' => $request->price_visible]);
            if ($res) {
                $insert = [
                    'request_id' =>  $request->productId,
                    'admin_id' => Auth::user()->id,
                    'action_type' => $request->changeStatus,
                    'reason' => $request->reason
                ];
                InventoryLog::create($insert);
                return redirect()->back()->with(['message' => 'Inventory status changed  successfully !', 'type' => 'success']);
            }
        } else {
            //for seller
            if ($request->user_type == 1) {
                if (!$request->selected_users) {
                    // $users =   Seller::select('id')->where('status', 1)->where('account_type', 1)->pluck('id');
                    $users = [];
                } else {
                    $users = $request->selected_users;
                }
            } else {
                if (!$request->selected_users) {
                    // $users = User::select('id')->where('status', 1)->where('account_type', 1)->pluck('id');
                    $users = [];
                } else {
                    $users = $request->selected_users;
                }
            }

            SelectedUser::where('request_id', $request->productId)->delete();
            if (count($users)) {
                foreach ($users as $user) {
                    $data = [
                        'request_id' => $request->productId,
                        'user_id' => $user,
                        'user_type' => $request->user_type
                    ];
                    SelectedUser::create($data);
                }
            }
            $res =  \App\Request::where('id', $request->productId)->update(['post_status' => $request->changeStatus, 'is_price_visible' => $request->price_visible]);
            if ($res) {
                $insert = [
                    'request_id' =>  $request->productId,
                    'admin_id' => Auth::user()->id,
                    'action_type' => $request->changeStatus,
                    'reason' => $request->reason
                ];
                InventoryLog::create($insert);
                return redirect()->back()->with(['message' => 'Inventory status changed  successfully !', 'type' => 'success']);
            }
        }

        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
    }

    public function details($productId)
    {
        $productDetails = \App\Request::where('id', $productId)
            ->with('admin', 'requestImages', 'details.scrapType', 'details.scrapForm', 'quantityUnit:id,unit_name', 'productLog.actionTakenBy')
            ->first();
        //dd($productDetails);
        return view('admin.inventory.details', ['productDetails' => $productDetails]);
    }

    // Edit Inventory

    public function editInventory($productId)
    {
        // dd('788586');
        $productDetails = \App\Request::where('id', $productId)
            ->with('admin', 'requestImages', 'details.scrapType', 'details.scrapForm', 'quantityUnit:id,unit_name', 'productLog.actionTakenBy')
            ->first();
        //dd($productDetails);
        return view('admin.inventory.edit-inventory', ['productDetails' => $productDetails]);
    }

    public function updateInventory(Request $request)
    {
        // dd($request->all());
        $valid = $request->validate([
            'requested_to' => 'required|numeric',
            'scrap_type_id' => 'required|exists:scrap_types,id',
            'scrap_color' => 'required|string',
            'supply_type' => 'required|string',
            'application' => 'required',
            'quantity' => 'required|numeric',
            'quantity_unit_id' => 'required|numeric',
            'wash_type' => 'required|integer',
            'moisture' => 'required_if:wash_type,1|nullable',
            'shortage' => 'required_if:wash_type,0|nullable',
            'price' => 'required',
            'additional_information' => 'nullable',
            "images"  => 'nullable',
            "validity" => 'required|date',
            "latitude" => 'required',
            "longitude" => 'required',
            "product_code" => 'required'

        ], [
            "latitude.required" => "Please select valid location !",
            "quantity_unit_id.required" => "Please select quantity unit",
            "wash_type.integer" => "Please select wash type"
        ]);

        try {
            $user = Auth::user();
            $requestData = [
                'requested_to' => $request->requested_to,
                'user_id' => Auth::user()->id,
                'user_type' => 3,
                'request_type' => 1,
                'quantity' => $request->quantity,
                'quantity_unit_id' => $request->quantity_unit_id,
                'validity' => sqlDateFormat($request->validity),
                'request_status' => 7,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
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
            
            $createRequest = \App\Request::where('id', $request->id)->update([

                'requested_to' => $request->requested_to,
                'user_id' => Auth::user()->id,
                'user_type' => 3,
                'request_type' => 1,
                'quantity' => $request->quantity,
                'quantity_unit_id' => $request->quantity_unit_id,
                'validity' => sqlDateFormat($request->validity),
                'request_status' => 7,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'price' => $request->price,
                'plasso_price' => $request->price,
                'product_code' => $request->product_code


            ]);
            if ($request->requested_to == 1) {
                $createRequest = \App\Request::where('id', $request->id)->update([
                    'final_price_seller' => $request->price,
                ]);
            } elseif ($request->requested_to == 2) {
                $createRequest = \App\Request::where('id', $request->id)->update([
                    'final_price_buyer' => $request->price,
                ]);
            }
            if ($createRequest) {

                $requestDetailsData = [

                    'request_id' => $request->id,
                    'scrap_color' => $request->scrap_color,
                    'scrap_type_id' => $request->scrap_type_id,
                    'scrap_form_id' => $request->scrap_form_id,
                    'supply_type' => $request->supply_type,
                    'wash_type' => $request->wash_type,
                    'moisture' => $request->moisture,
                    'shortage' => $request->shortage,
                    'application' => $request->application,
                    'additional_information' => $request->additional_information,
                    'latitude' => $request->latitude,
                    'longitude' => $request->longitude,
                    'state' => $request->state,
                    'city' => $request->city,
                    'address' => $request->address,
                    'pincode' => $request->pincode ?? 281001,
                ];

                RequestDetail::where('request_id', $request->id)->update($requestDetailsData);

                // foreach ($request->images as $image) {
                //     $name = time() . $image->getClientOriginalName();
                //     $destination_path = "product";
                //     $path = $image->storeAs($destination_path . '/' . $user->id, $name, 'public');
                //     $insert['request_id'] = $request->id;
                //     $insert['image'] = Storage::url($path);
                //     $res = RequestImage::create($insert);
                // }

                if ($request->hasFile('images') && $request->images) {
                    RequestImage::where('request_id', $request->id)->delete();
                    foreach ($request->images as $image) {
                        $name = time() . $image->getClientOriginalName();
                        $destination_path = "product";
                        $path = $image->storeAs($destination_path . '/' . $user->id, $name, 'public');
                        $insert['request_id'] = $request->id;
                        $insert['image'] = Storage::url($path);
                        $res = RequestImage::create($insert);
                    }
                }

                $insert = [
                    'request_id' =>   $request->id,
                    'admin_id' => Auth::user()->id,
                    'action_type' => 4, //edit
                    'reason' => 'Product added by ' . Auth::user()->name
                ];
                InventoryLog::create($insert);
                sendFCM(trans('message.requestAdded'), $user);
                DB::commit();
                // return res_success(trans('message.requestAdded'));

                return redirect()->route('inventory')->with(['message' => 'Inventory Updated successfully !', 'type' => 'success']);
            }
        } catch (Exception $ex) {
            DB::rollBack();
            return res_exception($ex->getMessage());
        }
        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
    }
}
