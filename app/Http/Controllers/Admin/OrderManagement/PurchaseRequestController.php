<?php

namespace App\Http\Controllers\Admin\OrderManagement;

use DB;
use App\Admin;
use App\AdminBuyerDelivery;
use App\AdminBuyerPayment;
use App\AdminBuyerPo;
use App\BuyerAdminDispatchedDetail;
use App\BuyerAdminPaymentStatus;
use App\BuyerDispatchDetail;
use App\BuyerDispatchStep;
use App\Exports\BuyerRequestExport;
use App\Http\Controllers\Controller;
use App\Mail\BuyerPo;
use App\Mail\SendPoBuyer;
use App\Model\AdminBuyerRating;
use App\Model\BuyerRequestLog;
use App\Model\Order;
use App\Model\OrderSellerResponse;
use App\Model\Product;
use App\Model\ScrapForm;
use App\Model\ScrapType;
use App\OfflineSeller;
use App\OrderSellerRequestLog;
use App\RequestDetail;
use App\RequestImage;
use App\RequestLog;
use App\RequestPickingStatus;
use App\Seller;
use App\SellerAdminDelivery;
use App\SellerAdminPayment;
use App\SellerAdminPaymentStatus;
use App\SellerAdminPickup;
use App\SellerAdminPo;
use App\SellerDeliveryTerm;
use App\SellerPaymentNegotiation;
use App\User;
use App\ViewBuyerDeliveryDetail;
use App\ViewBuyerDeliveryStep;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;
use PhpParser\Node\Stmt\Else_;

class PurchaseRequestController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            try {
                $search = $request->search;
                $purchaseRequest = Order::with('sellerResponse')->whereHas('user', function ($query) use ($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%');
                    $query->orWhere('email', 'LIKE', '%' . $search . '%');
                    $query->orWhere('company_name', 'LIKE', '%' . $search . '%');
                    $query->orWhere('mobile_no', 'LIKE', '%' . $search . '%');
                });
                if ($request->from_date) {
                    $purchaseRequest = $purchaseRequest->whereDate('created_at', '>=', Carbon::parse($request->from_date));
                }
                if ($request->to_date) {
                    $purchaseRequest = $purchaseRequest->whereDate('created_at', '<=', Carbon::parse($request->to_date));
                }
                if ($request->status) {
                    $purchaseRequest = $purchaseRequest->where('status', $request->status);
                }

                $purchaseRequest = $purchaseRequest->orderBy('id', 'DESC')
                    ->with('user', 'product.scrapType',)
                    ->with('scrapType',)
                    ->with('scrapForm',)
                    ->with('quantityUnit:id,unit_name', 'buyerRequestLog.actionTakenBy')
                    ->paginate(ITEM_PER_PAGE);



                foreach ($purchaseRequest as $key => $item) {

                    $admin = Admin::where('id', Auth::user()->id)->with('role')->first();
                    $purchaseRequest[$key]->isAdmin = $admin->role->role_name == 'admin' ? 1 : 0;
                    $purchaseRequest[$key]->created_on = $item->created_at;
                }

                $count = Order::count();
                return response()->json(['data' => $purchaseRequest, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }
        $scrapType = ScrapType::select('id', 'scrap_type_name')->get();
        $scrapForm = ScrapForm::select('id', 'scrap_form_name')->get();
        return view('admin.order-management.purchase-request', ['scrapType' => $scrapType, 'scrapForm' => $scrapForm]);
    }



    public function details($orderId)
    {
        // dd('details');
        // Order details View Section
        \App\Request::where('id', $orderId)->update(['is_seen' => 1]);
        $orderDetails = \App\Request::where('id', $orderId)
            ->with('user', 'details', 'details.scrapType', 'requestImages', 'quantityUnit:id,unit_name')
            ->first();
        return view('admin.order-management.purchase-request-detail', ['orderDetails' => $orderDetails]);
    }


    //function to add price of custom order by admin
    public function addPrice(Request $request)
    {

        $request->validate(['price' => 'required|numeric', 'reason' => 'required|string']);
        $res = Order::where('id', $request->orderId)->update(['price' => $request->price, 'remaining_amount' => $request->price]);

        if ($res) {
            $insert = [
                'order_id' =>   $request->orderId,
                'admin_id' => Auth::user()->id,
                'action_type' => 6, //6=>add price status
                'reason' => $request->reason
            ];
            BuyerRequestLog::create($insert);
            return redirect()->back()->with(['message' => 'Price updated successfully !', 'type' => 'success']);
        }
        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
    }

    //rating and review for the buyer
    public function rating(Request $request)
    {
        $valid = $request->validate([
            'payment' => 'required|max:5',
            'attitude' => 'required|max:5',
            'professionalism' => 'required|max:5',
            'others' => 'required|max:5',
        ]);

        if ($valid) {
            $rating = ($request->payment + $request->attitude + $request->professionalism + $request->others) / 4;
            $valid['rating'] = $rating;
            $valid['review'] = $request->review ?? '';
            $valid['user_id'] = $request->user_id;
            $valid['request_id'] = $request->order_id;
            $valid['rated_by'] = Auth::user()->id;


            $res = AdminBuyerRating::create($valid);

            if ($res) {
                return redirect()->back()->with(['message' => 'Rating & review submitted successfully !', 'type' => 'success']);
            }
            return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
        }
    }


    //export seller order data
    public function export()
    {
        $sellerProduct = \App\Request::where('user_type', 2)->where('request_type', 1)->with('user', 'quantityUnit:id,unit_name', 'details.scrapType')->get();

        $arr = [];
        $i = 1;
        foreach ($sellerProduct as $key => $value) {

            $arr[$key]['serial_no'] = $i++;
            $arr[$key]['name'] = $value->user->name ?? '';
            $arr[$key]['email'] = $value->user->email ?? '';
            $arr[$key]['company_name'] = $value->user->company_name ?? '';
            $arr[$key]['mobile_no'] = $value->user->mobile_no ?? '';
            $arr[$key]['scrap_type'] = $value->details->scrapType->scrap_type_name;
            $arr[$key]['scrap_color'] = $value->details->scrap_color;
            $arr[$key]['application'] = $value->details->application ?? '';
            $arr[$key]['quantity'] = $value->quantity ?? '';
            $arr[$key]['unit'] = $value->quantityUnit ? $value->quantityUnit->unit_name : '';
            $arr[$key]['created_at'] = dateTimeFormat($value->created_at);
        }

        return Excel::download(new  BuyerRequestExport($arr), 'Buyer order request.xlsx');
    }

    // View Response Seller Response
    public function viewResponse(Request $request, $requestId = null)
    {
        // dd(1);
        \App\Request::where('request_id', $requestId)->update(['is_seen' => 1]);
        if ($request->ajax()) {

            if ($request->type == 1) {

                $responses = \App\Request::where('request_id', $request->requestId)->where('request_type', 2)->whereNull('is_assigned')->where('user_type', 1)->with('seller', 'details')->get();

                return res(200, 'order response', $responses);
            }

            // It is for Offline Vendor
            if ($request->type == 2) {
                $responses = \App\Request::where('id', $request->requestId)->first();
                $search = $request->search ?? null;
                if ($search)
                    $companyName = Seller::where('company_name', 'LIKE', '%' . $search . '%')->get();
                $data = [
                    "seller" => $companyName ?? [],
                    "remaining_quantity" => $responses->remaining_quantity ?? null
                ];
                return res(200, 'order response', $data);
            }

            if ($request->type == 3) {

                $order =  \App\Request::where('request_id', $request->requestId)->where('request_type', 2)->whereNotNull('is_assigned')->whereIn('user_type', [1, 3])->with('seller', 'details')->get();

                return res(200, 'order response', $order);
            }
        }
        return view('admin.order-management.buyer-view-response', ['requestId' => $requestId]);
    }


    // Accepted button change status 
    public function changeResponse(Request $request)
    {
        // dd($request->all());
        try {
            //for offline 
            if ($request->type == 'offline') {
                $exist = \App\Request::where('request_id', $request->response_id)
                    ->where('user_id', $request->seller_id)
                    ->where('user_type', 1)
                    ->where('request_type', 2)
                    ->first();
                if ($exist) {
                    return back()->with(['tab' => 2, 'message' => 'We have received your Request for this item. You may make another.', 'type' => 'failed']);
                }

                $requestDetails = \App\Request::where('id', $request->response_id)
                    ->with('details')
                    ->first();



                $data = [
                    'user_id' => $request->seller_id,
                    'user_type' => 1,
                    'request_id' => $request->response_id,
                    'request_type' => 2,
                    'quantity' => $requestDetails->quantity,
                    'quantity_unit_id' => $requestDetails->quantity_unit_id,
                    'price' => $requestDetails->price,
                    'latitude' => $requestDetails->latitude,
                    'longitude' => $requestDetails->longitude,
                    'is_assigned' => $request->seller_id
                ];
                DB::beginTransaction();
                $createRequest = \App\Request::create($data);
                if ($createRequest) {

                    $requestDetailsData = [
                        'request_id' => $createRequest->id,
                        'scrap_color' => $requestDetails->details->scrap_color,
                        'scrap_type_id' => $requestDetails->details->scrap_type_id,
                        'scrap_form_id' => $requestDetails->details->scrap_form_id,
                        'supply_type' => $requestDetails->details->supply_type,
                        'wash_type' => $requestDetails->details->wash_type,
                        'moisture' => $requestDetails->details->moisture,
                        'shortage' => $requestDetails->details->shortage,
                        'application' => $requestDetails->details->application,
                        'additional_information' => $requestDetails->details->additional_information,
                        'latitude' => $requestDetails->latitude,
                        'longitude' => $requestDetails->longitude,
                        'state' => $requestDetails->state,
                        'city' => $requestDetails->city,
                        'address' => $requestDetails->address,
                        'pincode' => $requestDetails->pincode ?? 111111,
                    ];

                    $detailsCreated = RequestDetail::create($requestDetailsData);
                    $images = RequestImage::where('request_id', $request->response_id)->get();
                    if ($images) {
                        foreach ($images as $image) {
                            $insert['request_id'] = $createRequest->id;
                            $insert['image'] = $image->image;
                            $res = RequestImage::create($insert);
                        }
                    }

                    // sendFCM(trans('We have received your request. !!'), $user);
                    DB::commit();
                    return back()->with(['tab' => 2, 'message' => 'We have received your request. !!', 'type' => 'success']);
                }
            }

            $sample = \App\Request::where('id', $request->response_id)->where('user_id', $request->seller_id)->first();
            // dd($request->response_id);
            // dd($request->all());
            // dd($sample->response_id);
            // dd($sample);

            // dd($update_neg_quantity);
            // dd($update_neg_quantity->remaining_quantity);
            if (isset($request->poStatus) && ($request->poStatus != null)) {
                // dd($sample);
                // dd($sample->request_id);
                $update_neg_quantity = \App\Request::where('id', $request->response_id)->first();
                if ($request->poStatus == 1) {
                    if ($update_neg_quantity->remaining_quantity == 0 || $update_neg_quantity->remaining_quantity == null || $update_neg_quantity->remaining_quantity == '') {
                        $update_remaining_quantity = $update_neg_quantity->quantity - $sample->negotiated_quantity;
                         if($update_remaining_quantity == 0) {
                            $update_neg_quantity = \App\Request::where('id', $sample->request_id)->update(['is_sold' => 1]);

                            }
                        $update_neg_quantity = \App\Request::where('id', $sample->request_id)->update(['remaining_quantity' => $update_remaining_quantity]);
                    } else {
                        $update_remaining_quantity = $update_neg_quantity->remaining_quantity - $sample->negotiated_quantity;
                          if($update_remaining_quantity == 0) {
                            $update_neg_quantity = \App\Request::where('id', $sample->request_id)->update(['is_sold' => 1]);

                            }
                        $update_neg_quantity = \App\Request::where('id', $sample->request_id)->update(['remaining_quantity' => $update_remaining_quantity]);
                    }
                    $po_status = [
                        'request_status' => 7,
                        'under_plasso' => Carbon::now()
                    ];
                } else {
                    $po_status = [
                        'request_status' => 10,
                        'rejected_at'    => Carbon::now()
                    ];
                }

                \App\Request::where('request_id', $request->response_id)->where('is_assigned', '!=', null)->update($po_status);
            }
            if (isset($request->type) && ($request->type == 'selected_seller_accept')) {
                // dd($request->all());
                $requestDetails = RequestDetail::where('request_id', $request->response_id)->first();
                if (in_array($requestDetails->scrap_form_id, [1, 2])) {
                    $arrayData = [
                        'request_status' => 4,
                        'accepted_at' => Carbon::now(),
                        'in_process' => Carbon::now()
                    ];
                } else {

                    $arrayData = [
                        'request_status' => 2
                    ];
                }

                \App\Request::where('request_id', $request->response_id)->where('is_assigned', '!=', null)->update($arrayData);

                return  res_success('success'); // redirect()->route('custom.ordermanagement.purchase')->with(['message' => 'Success', 'type' => 'success']);
            }
            if (isset($request->type) && ($request->type == 'selected_seller_reject')) {

                // dd($request->all());
                $requestDetails = RequestDetail::where('request_id', $request->response_id)->first();
                if (in_array($requestDetails->scrap_form_id, [1, 2])) {
                    $arrayData = [
                        'request_status' => 10,
                        'rejected_at'    => Carbon::now()
                    ];
                } else {

                    $arrayData = [
                        'request_status' => 2
                    ];
                }

                \App\Request::where('request_id', $request->response_id)->where('is_assigned', '!=', null)->update($arrayData);

                return  res_success('success'); // redirect()->route('custom.ordermanagement.purchase')->with(['message' => 'Success', 'type' => 'success']);
            } elseif ($sample->request_status == 0) {
                \App\Request::where('id', $request->response_id)->where('user_id', $request->seller_id)->update(['is_assigned' => $request->seller_id, 'request_status' => 1]);
                $insert = [
                    'request_id' => $request->response_id,
                    'admin_id' => Auth::user()->id,
                    'action_type' => 1,
                    'reason' => $request->reason
                ];
                RequestLog::create($insert);

                return back()->with(['tab' => 3, 'message' => 'Success', 'type' => 'success']);
            } elseif ($sample->request_status == 2) {
                \App\Request::where('id', $request->response_id)->where('user_id', $request->seller_id)->update(['is_assigned' => $request->seller_id, 'request_status' => 3]);
                $insert = [
                    'request_id' => $request->response_id,
                    'admin_id' => Auth::user()->id,
                    'action_type' => 1,
                    'reason' => $request->reason
                ];
                RequestLog::create($insert);

                return back()->with(['tab' => 3, 'message' => 'Success', 'type' => 'success']);
            } elseif ($sample->request_status == 3) {
                if (isset($request->sampleStatus) && $request->sampleStatus == 0) {
                    $sample_status = [
                        'is_assigned' => $request->seller_id,
                        'request_status' => 10,
                        'rejected_at'    => Carbon::now()
                    ];
                } else {
                    $sample_status = [
                        'is_assigned' => $request->seller_id,
                        'request_status' => 4,
                        'in_process'     => Carbon::now()
                    ];
                }
                \App\Request::where('id', $request->response_id)->where('user_id', $request->seller_id)->update($sample_status);
                $insert = [
                    'request_id' => $request->response_id,
                    'admin_id' => Auth::user()->id,
                    'action_type' => 1,
                    'reason' => $request->reason
                ];
                RequestLog::create($insert);

                return back()->with(['tab' => 3, 'message' => 'Success', 'type' => 'success']);
            } elseif ($sample->request_status == 6) {

                DB::beginTransaction();
                \App\Request::where('id', $request->response_id)->where('user_id', $request->seller_id)->update($po_status);
                $requestData = \App\Request::where('id', $sample->request_id)->first();
                $buyerData = User::where('id', $requestData->user_id)->first();
                $negPrice = AdminBuyerPayment::where('request_id', $request->response_id)->first()->negotiated_price;
                $msg = 'Requested Item Located ' . 'Price :' . $negPrice . 'Date :' . Carbon::parse(dateFormator($request->date))->format('d M Y ');

                sendFCM($msg, $buyerData);

                $insert = [
                    'request_id' =>  $request->response_id,
                    'admin_id' => Auth::user()->id,
                    'action_type' => 6,
                    'reason' => $request->reason,
                    'is_accepted' => $request->poStatus
                ];
                RequestLog::create($insert);
                AdminBuyerPo::create([
                    'request_id' => $request->response_id,
                    'admin_id' => auth()->id(),
                    'po_number' => $request->po_no,
                    'po_date' => dateFormator($request->date),
                    'is_accepted' => $request->poStatus
                ]);
                DB::commit();

                // return back()->with(['tab' => 3, 'message' => 'Status changed']);
                return back()->with(['tab' => 3, 'message' => 'Status changed', 'type' => 'success']);
            }

            // return redirect()->route('buyer.view.response', ['request_id' => $request->response_id])->with(['message' => 'Status changed']);
            return redirect()->route('buyer.view.response', ['request_id' => $request->response_id])->with(['message' => 'Status changed', 'type' => 'success']);
        } catch (Exception $ex) {
            // dd($ex->getMessage() . $ex->getLine());
            return back()->with(['message' => 'Something Went Wrong Please Try Again !', 'type' => 'failed']);
        }
    }


    // Seller Admin Negotiation Status 
    public function negotiationStatus($orderId)
    {
        $orderDetails = \App\Request::where('id', $orderId)
            ->with('seller')
            ->with('quantityUnit:id,unit_name')
            ->with('details.scrapType')
            ->first();

        // dd($orderDetails);


        return view('admin.order-management.negotiation', ['orderDetails' => $orderDetails]);
    }




    // Save For Request Picking Status 
    public function savedRequestpicking(Request $request)
    {
        $insert = [
            'order_seller_response_id' => $request->orderSellerResponseId,
            'date' => dateFormator($request->date),
            'time' => $request->time,
            'admin_id' => Auth::user()->id,
            'order_picked_by_details' => $request->order_picked_by_details,
            'location_of_scrap' => $request->location_of_scrap,
            'vechicle_type' => $request->vechicle_type,
            'vechicle_number' => $request->vechile_no,
            'driver_name' => $request->driver_name,
            'location_of_delivery' => $request->location_of_delivery,
            'driver_mobile_no' => $request->driver_mobile_no,
            'reason' => $request->reason,
            'latitude_of_scrap' => $request->latitude,
            'longitude_of_scrap' => $request->longitude,
            'latitude_of_delivery' => $request->delivery_latitude,
            'longitude_of_delivery' => $request->delivery_longitude,

        ];
        RequestPickingStatus::create($insert);

        return redirect()->back()->with(['message' => 'Success', 'type' => 'success']);
    }



    // Submit For Negotiation Terms and Delivery Terms on negotiations (Sellers)

    public function submitNegotiation(Request $request)
    {


        $request->validate([
            'buyers_price' => 'required',
            'reason' => 'required',
            'negotiated_price' => 'required',
            'payment_terms' => 'required|array',
            'payment_terms.*.schedule_date' => 'required',
            'payment_terms.*.remarks' => 'nullable',
            'delivery_terms' => 'required|array',
            'delivery_terms.*.schedule_date' => 'required',
            'delivery_terms.*.schedule_time' => 'nullable',
        ], [
            'payment_terms.*.schedule_date.required' => 'Please select date',
            'payment_terms.*.schedule_amount.required' => 'Please enter amount',
            'delivery_terms.*.schedule_date.required' => 'Please select date',
            'delivery_terms.*.schedule_time.required' => 'Please enter time',
        ]);
        try {
            DB::beginTransaction();
            foreach ($request->payment_terms as $key => $paymentTerms) {

                if ($paymentTerms['schedule_date'] != null) {
                    $paymentTermArray = [
                        'admin_id' => Auth::user()->id,
                        'scheduled_date' => date("Y-m-d", strtotime(str_replace('/', '-', $paymentTerms['schedule_date']))),
                        'scheduled_amount' => $paymentTerms['schedule_amount'],
                        'remarks' => $paymentTerms['remarks'] ?? '',
                        'request_id' => $request->order_id,
                        'negotiated_price' => $request->negotiated_price,
                        'negotiated_quantity' => $request->negotiated_price
                    ];

                    SellerAdminPayment::create($paymentTermArray);
                }
            }

            // Delivery Terms
            foreach ($request->delivery_terms as $key => $deliveryTerms) {
                if ($deliveryTerms['schedule_date'] != null) {
                    $deliveryTermArray = [
                        'admin_id' => Auth::user()->id,
                        'scheduled_date' => date("Y-m-d", strtotime(str_replace('/', '-', $deliveryTerms['schedule_date']))),
                        'scheduled_time' => $deliveryTerms['schedule_time'] ?? '',
                        'remarks' => $deliveryTerms['remarks'] ?? '',
                        'delivery_step' => $deliveryTerms['delivery_step'],
                        'request_id' => $request->order_id

                    ];
                    SellerAdminDelivery::create($deliveryTermArray);
                }
            }
            \App\Request::where('id', $request->order_id)->update(['negotiated_price' => $request->negotiated_price, 'negotiated_quantity' => $request->negotiated_quantity, 'gst_tax' => $request->gst_tax, 'final_price_buyer' => $request->buyers_price, 'request_status' => 5, 'validity' => $request->validity ? date("Y-m-d", strtotime(str_replace('/', '-', $request->validity))) : null]);
            $logInsert = [

                'request_id' => $request->order_id,
                'admin_id' => Auth::user()->id,
                'action_type' => 5,
                'reason' => $request->reason

            ];
            RequestLog::create($logInsert);

            DB::commit();
            return redirect()->route('custom.ordermanagement.sale')->with(['message' => 'Success', 'type' => 'success']);
        } catch (Exception $ex) {
            return back()->with(['message' => 'Something Went Wrong Please Try Again !', 'type' => 'failed']);
        }
    }

    public function submitFailedNegotiation(Request $request)
    {
        // dd($request->all());
        try {
            \App\Request::where('id', $request->order_id)->update(['request_status' => 10, 'rejected_at' => Carbon::now()]);
            $logInsert = [

                'request_id' => $request->order_id,
                'admin_id' => Auth::user()->id,
                'action_type' => 5,
                'reason' => $request->failed_reason

            ];
            RequestLog::create($logInsert);
            return redirect()->route('custom.ordermanagement.purchase')->with(['message' => 'Success', 'type' => 'success']);
        } catch (Exception $ex) {
            return back()->with(['message' => 'Something Went Wrong Please Try Again !', 'type' => 'failed']);
        }
    }

    // Create PO

    public function createPo($requestId)
    {

        try {
            $relations = [
                'buyerDispatchStepsData',
                'buyerDispatchStepsData.buyerDispatchDetailsData'
            ];
            $request_logs = RequestLog::where('request_id', $requestId)->with($relations)->get();
            return view('admin.order-management.buyer-create-po', compact('request_logs', 'requestId'));
        } catch (Exception $ex) {
            return redirect()->back()->with(['message' => 'Something Went Wrong Please Try Again !', 'type' => 'failed']);
        }
    }



    //create po for seller response on buyer custom reauets
    public function createResponsePo($requestId)
    {
        try {
            $paymentSchedules = AdminBuyerPayment::where('request_id', $requestId)->get();
            // dd($paymentSchedules);
            $deliverySchedules = AdminBuyerDelivery::where('request_id', $requestId)->get();
            // dd($deliverySchedules);
            return view('admin.order-management.seller-response-create-po', compact('paymentSchedules', 'deliverySchedules', 'requestId'));
        } catch (Exception $ex) {
            return redirect()->back()->with(['message' => 'Something Went Wrong Please Try Again !', 'type' => 'failed']);
        }
    }

    public function sendMailResponseSeller(Request $request)
    {
        // dd(6456);
        $relations = [
            'requestdetailData',
            'requestdetailData.scrapType',
            'requestdetailData.scrapTypeColor',
            'requestdetailData.scrapForm',
            'requestData',
            'requestData.quantityUnit',
            'requestData.user',
            'requestData.seller',
            'buyerDispatchStepsData',
            'buyerDispatchStepsData.buyerDispatchDetailsData'
        ];

        $paymentSchedules = AdminBuyerPayment::where('request_id', $request->id)->get();
        $deliverySchedules = AdminBuyerDelivery::where('request_id', $request->id)->get();
        // dd($deliverySchedules);
        $requestLogs = RequestLog::where('request_id', $request->id)->with($relations)->get();
        // dd($requestLogs);
        if ($requestLogs->first()->requestData->user_type == 1) {
            $email = $requestLogs->first()->requestData->seller->email;
        } else {
            $email = $requestLogs->first()->requestData->user->email;
        }
        //return $requestLogs->first()->requestData;
        // Mail::mailer('smtp1')->to($email)->send(new SendPoBuyer($requestLogs, $paymentSchedules, $deliverySchedules));
        Mail::mailer('smtp1')->to('purchase.plant@plasso.in')->send(new SendPoBuyer($requestLogs, $paymentSchedules, $deliverySchedules));

        \App\Request::where('id', $request->id)->update(['request_status' => 6]);
        return redirect()->route('inventory')->with(['message' => 'Success', 'type' => 'success']);
    }
    // Send Mail To Buyer
    public function sendMailBuyer(Request $request)
    {
        // dd($request->all());
        $relations = [
            'requestdetailData',
            'requestdetailData.scrapType',
            'requestdetailData.scrapTypeColor',
            'requestdetailData.scrapForm',
            'requestData',
            'requestData.quantityUnit',
            'requestData.user',
            'requestData.seller',
            'buyerDispatchStepsData',
            'buyerDispatchStepsData.buyerDispatchDetailsData'
        ];

        $requestLogs = RequestLog::where('request_id', $request->id)->with($relations)->get();
        $deliverySchedules = AdminBuyerDelivery::where('request_id', $request->id)->get();
        $paymentSchedules = AdminBuyerPayment::where('request_id', $request->id)->get();

        if ($requestLogs->first()->requestData->user_type == 2) {
            $email = $requestLogs->first()->requestData->seller->email;
        } else {
            $email = $requestLogs->first()->requestData->user->email;
        }
        // dd($requestLogs->first()->requestData->seller->email);

        Mail::mailer('smtp')->to('purchase.plant@plasso.in')->send(new BuyerPo($requestLogs, $paymentSchedules, $deliverySchedules));
        // Mail::mailer('smtp1')->to($email)->send(new SendPoBuyer($requestLogs));
        \App\Request::where('id', $request->id)->update(['request_status' => 6]);

        return redirect()->route('custom.ordermanagement.purchase')->with(['message' => 'Success', 'type' => 'success']);
    }
    // New Index of Buyer Custom request
    public function indexPurchaseRequest(Request $request)
    {
        if ($request->ajax()) {


            try {
                $search = $request->search;
                $products = \App\Request::where('user_type', 2)->where('request_type', 1)->whereHas('user', function ($query) use ($search) {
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
                }

                $count = \App\Request::where('user_type', 2)->where('request_type', 1)->count();

                return response()->json(['data' => $products, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }
        $scrapType = ScrapType::get();
        return view('admin.order-management.buyer-request', ['scrapType' => $scrapType]);
    }

    // Change Validity
    public function changeValidity(Request $request)
    {

        $request->validate([
            'validity' => 'required',
            'reason' => 'required|string'
        ]);
        if ($request->validity != '' && \App\Request::where('id', $request->orderId)->update(['validity' => sqlDateFormat($request->validity), 'request_status' => 1])) {

            $insert = [
                'request_id' =>  $request->orderId,
                'admin_id' => Auth::user()->id,
                'action_type' => 1,
                'reason' => $request->reason,

            ];
            RequestLog::create($insert);
            return redirect()->route('custom.ordermanagement.purchase')->with(['message' => 'Validity changed successfully !', 'type' => 'success']);
        }
        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
    }

    // Change Status
    public function changeStatus(Request $request)
    {

        $product = \App\Request::where('id', $request->productId, $request->productStatus)->first();

        $user = User::select('id', 'device_token', 'user_type')->where('id', $product->user_id)->first();

        if ($request->changeStatus != 10) {

            $accept = [
                'request_status' => 2,
                'accepted_at' => Carbon::now(),
                'in_process' => Carbon::now()
            ];

            $initial = [
                'request_status' => 3,


            ];

            if (isset($request->sampleStatus) && $request->sampleStatus == 0) {
                $sample_status = [
                    'request_status' => 10,
                    'rejected_at'    => Carbon::now()
                ];
            } else {
                $sample_status = [
                    'request_status' => 4,
                    'in_process'     => Carbon::now()
                ];
            }

            $negotiation_status = [
                'request_status' => 5,
                'in_processing' => Carbon::now()
            ];
            // Po Status
            if (isset($request->poStatus) && $request->poStatus == 0) {
                $po_status = [
                    'request_status' => 10,
                    'rejected_at'    => Carbon::now()

                ];
            } else {
                $po_status = [
                    'request_status' => 7,
                    'under_plasso' => Carbon::now()
                ];
            }

            $reject = [
                'request_status' => 10,
                'rejected_at' => Carbon::now()

            ];

            if ($request->productStatus == 0 || $request->productStatus == 1) {

                $requestDetails = RequestDetail::where('request_id', $request->productId)->first();
                if (in_array($requestDetails->scrap_form_id, [1, 2])) {
                    $accept = [
                        'request_status' => 4,
                        'accepted_at' => Carbon::now(),
                        'in_process' => Carbon::now()
                    ];
                    $product->update($accept);
                } else {

                    $product->update($accept);
                }
                sendFCM('Order accepted successfully !', $user);

                $insert = [
                    'request_id' =>  $request->productId,
                    'admin_id' => Auth::user()->id,
                    'action_type' => 2,
                    'reason' => $request->reason
                ];
                RequestLog::create($insert);
            } elseif ($request->productStatus == 2) {
                $product->update($initial);
                sendFCM('Initiate Sample success !', $user);

                $insert = [
                    'request_id' =>  $request->productId,
                    'admin_id' => Auth::user()->id,
                    'action_type' => 3,
                    'reason' => $request->reason
                ];
                RequestLog::create($insert);
            } // Sample Status 
            elseif ($request->productStatus == 3) {
                $product->update($sample_status);
                sendFCM('Sample Status Updated !', $user);

                $insert = [
                    'request_id' =>  $request->productId,
                    'admin_id' => Auth::user()->id,
                    'action_type' => 4,
                    'reason' => $request->reason,
                    'is_accepted' => $request->sampleStatus
                ];
                RequestLog::create($insert);
            } // Negotiation Status
            elseif ($request->productStatus == 6) {
                DB::beginTransaction();
                $product->update($po_status);
                sendFCM('PO Status Updated !', $user);

                $insert = [
                    'request_id' =>  $request->productId,
                    'admin_id' => Auth::user()->id,
                    'action_type' => 7,
                    'reason' => $request->reason,
                    'is_accepted' => $request->poStatus
                ];
                RequestLog::create($insert);
                SellerAdminPo::create([
                    'request_id' => $request->productId,
                    'admin_id' => auth()->id(),
                    'po_number' => $request->po_no,
                    'po_date' => date("Y-m-d", strtotime(str_replace('/', '-', $request->date))),
                    'is_accepted' => $request->poStatus
                ]);
                DB::commit();
            } else {
                $product->update($reject);
                sendFCM('Order rejected !', $user);
                $insert = [
                    'request_id' =>  $request->productId,
                    'admin_id' => Auth::user()->id,
                    'action_type' => 10,
                    'reason' => $request->reason
                ];
                RequestLog::create($insert);
            }



            return redirect()->back()->with(['message' => 'Buyer Product '  . '  successfully !']);
            // return redirect()->back()->with(['message' => 'Buyer Product '  . '  successfully !', 'type' => 'success']);
        }
        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
    }

    // Buyer Admin Status
    public function buyerNegotiationStatus($orderId)
    {
        // dd('Hello');   

        $orderDetails = \App\Request::where('id', $orderId)
            ->with('user', 'details.scrapForm')
            ->with('quantityUnit:id,unit_name')
            ->first();
        return view('admin.order-management.buyer-request-negotiation', ['orderDetails' => $orderDetails]);
    }

    // Submit Button Buyer Negotiation Status
    public function submitBuyerNegotiation(Request $request)
    {

        $request->validate([
            'negotiated_price' => 'required',
            'payment_terms' => 'required|array',
            'payment_terms.*.schedule_date' => 'required',
            'payment_terms.*.remarks' => 'nullable',
            'delivery_terms' => 'required|array',
            'delivery_terms.*.schedule_date' => 'required',
            'delivery_terms.*.schedule_time' => 'nullable',
        ], [
            'payment_terms.*.schedule_date.required' => 'Please select date',
            'payment_terms.*.schedule_amount.required' => 'Please enter amount',
            'delivery_terms.*.schedule_date.required' => 'Please select date',
            'delivery_terms.*.schedule_time.required' => 'Please enter time',
        ]);
        try {
            DB::beginTransaction();
            foreach ($request->payment_terms as $key => $paymentTerms) {

                if ($paymentTerms['schedule_date'] != null) {
                    $paymentTermArray = [
                        'admin_id' => Auth::user()->id,
                        'scheduled_date' => date("Y-m-d", strtotime(str_replace('/', '-', $paymentTerms['schedule_date']))),
                        'scheduled_amount' => $paymentTerms['schedule_amount'],
                        'remarks' => $paymentTerms['remarks'] ?? '',
                        'request_id' => $request->order_id,
                        'negotiated_price' => $request->negotiated_price
                    ];

                    SellerAdminPayment::create($paymentTermArray);
                }
            }

            // Delivery Terms
            foreach ($request->delivery_terms as $key => $deliveryTerms) {
                if ($deliveryTerms['schedule_date'] != null) {
                    $deliveryTermArray = [
                        'admin_id' => Auth::user()->id,
                        'scheduled_date' => date("Y-m-d", strtotime(str_replace('/', '-', $deliveryTerms['schedule_date']))),
                        'scheduled_time' => $deliveryTerms['schedule_time'] ?? '',
                        'remarks' => $deliveryTerms['remarks'] ?? '',
                        'delivery_step' => $deliveryTerms['delivery_step'],
                        'request_id' => $request->order_id

                    ];
                    SellerAdminDelivery::create($deliveryTermArray);
                }
            }
            //   \App\Request::where('request_id', $request->order_id)->update(['negotiated_price' => $request->negotiated_price]);
            \App\Request::where('id', $request->order_id)->update(['negotiated_price' => $request->negotiated_price, 'negotiated_quantity' => $request->negotiated_quantity, 'final_price_seller' => $request->buyers_price, 'request_status' => 5]);
            $logInsert = [

                'request_id' => $request->order_id,
                'admin_id' => Auth::user()->id,
                'action_type' => 5,
                'reason' => $request->reason

            ];
            RequestLog::create($logInsert);

            DB::commit();
            return redirect()->route('custom.ordermanagement.purchase')->with(['message' => 'Success', 'type' => 'success']);
        } catch (Exception $ex) {
            return back()->with(['message' => 'Please Enter Valid Details', 'type' => 'failed']);
        }
    }


    // Dispatched Details

    public function dispatchDetails($requestId)
    {
        $dispatchStep = BuyerDispatchStep::where('request_id', $requestId)->first();
        if (!$dispatchStep) {
            //for first/initial step
            return view('admin.order-management.dispatched-details-step-1', ['request_id' => $requestId]);
        } else {
            if ($dispatchStep->step == 1) {
                return view('admin.order-management.dispatched-details-step-2', ['request_id' => $requestId, 'dispatch_step_id' => $dispatchStep->id]);
            } elseif ($dispatchStep->step == 2) {
                return view('admin.order-management.dispatched-details-step-3', ['request_id' => $requestId, 'dispatch_step_id' => $dispatchStep->id]);
            } elseif ($dispatchStep->step == 3) {
                return view('admin.order-management.dispatched-details-step-4', ['request_id' => $requestId, 'dispatch_step_id' => $dispatchStep->id]);
            } elseif ($dispatchStep->step == 4) {
                return view('admin.order-management.dispatched-details-step-5', ['request_id' => $requestId, 'dispatch_step_id' => $dispatchStep->id]);
            }
        }
    }

    // Save Dispatched Details 
    public function savedispatchDetails(Request $request)
    {

        // return $request->all();
        if ($request->type == 1) {
            if ($request->step == 1) {
                $data = $request->validate([
                    'vehicle_type' => 'required',
                    'vehicle_no' => 'required',
                    'driver_name' => 'required',
                    'driver_mobile_no' => 'required',
                    'date' => 'required',
                    'time' => 'required',
                    'reason' => 'required'
                ]);
            } elseif ($request->step == 2) {
            }
        } else {
            $data = $request->validate([
                'vehicle_type' => 'required',
                'vechile_no' => 'required',
                'driver_name' => 'required',
                'driver_mobile_no' => 'required',
            ]);
        }
        try {
            //forplasso type dispatch details
            if ($request->type == 1) {
                if ($request->step == 1) {
                    $dispatchStep =  BuyerDispatchStep::create([
                        'request_id' => $request->request_id,
                        'step' => $request->step,
                        'type' => $request->type,
                        'admin_id' => Auth::user()->id
                    ]);
                    $data['buyer_dispatch_step_id'] = $dispatchStep->id;
                    $data['date'] = dateFormator($request->date);
                    $data['step'] = $request->step;
                    BuyerDispatchDetail::create($data);
                    return redirect()->route('custom.ordermanagement.purchase');
                } elseif ($request->step == 2) {
                    DB::beginTransaction();
                    BuyerDispatchStep::where('id', $request->dispatch_step_id)->update(['step' => $request->step]);
                    BuyerDispatchDetail::create([
                        'buyer_dispatch_step_id' => $request->dispatch_step_id,
                        'date' => dateFormator($request->date),
                        'step' => $request->step,
                        'time' => $request->time,
                        'vehicle_location' => $request->location ?? null,
                        'reason' => $request->reason
                    ]);
                    \App\Request::where('id', $request->request_id)->update(['delivery_initiated' =>  Carbon::now()]);
                    DB::commit();
                    return redirect()->route('custom.ordermanagement.purchase');
                } elseif ($request->step == 3) {
                    BuyerDispatchStep::where('id', $request->dispatch_step_id)->update(['step' => $request->step]);
                    BuyerDispatchDetail::create([
                        'buyer_dispatch_step_id' => $request->dispatch_step_id,
                        'date' => dateFormator($request->date),
                        'step' => $request->step,
                        'time' => $request->time,
                        'exp_complete_date' => dateFormator($request->exp_complete_date),
                        'exp_complete_time' => $request->exp_complete_time,
                        'reason' => $request->reason
                    ]);
                    return redirect()->route('custom.ordermanagement.purchase');
                } elseif ($request->step == 4) {

                    BuyerDispatchStep::where('id', $request->dispatch_step_id)->update(['step' => $request->step]);
                    BuyerDispatchDetail::create([
                        'buyer_dispatch_step_id' => $request->dispatch_step_id,
                        'date' => dateFormator($request->date),
                        'step' => $request->step,
                        'time' => $request->time,
                        'reason' => $request->reason
                    ]);
                    return redirect()->route('custom.ordermanagement.purchase');
                } elseif ($request->step == 5) {
                    DB::beginTransaction();
                    BuyerDispatchStep::where('id', $request->dispatch_step_id)->update(['step' => $request->step]);
                    BuyerDispatchDetail::create([
                        'buyer_dispatch_step_id' => $request->dispatch_step_id,
                        'date' => dateFormator($request->date),
                        'step' => $request->step,
                        'time' => $request->time,
                        'exp_complete_date' => dateFormator($request->exp_complete_date),
                        'exp_complete_time' => $request->exp_complete_time,
                        'reason' => $request->reason
                    ]);
                    \App\Request::where('id', $request->request_id)->update(['request_status' => 8, 'delivery_initiated' =>  Carbon::now()]);
                    $logInsert = [

                        'request_id' => $request->request_id,
                        'admin_id' => Auth::user()->id,
                        'action_type' => 8,
                        'reason' => $request->reason

                    ];
                    RequestLog::create($logInsert);
                    DB::commit();
                    return redirect()->route('custom.ordermanagement.purchase');
                } else {
                    //for other type dispatch details
                    DB::beginTransaction();
                    $dispatchStep =  BuyerDispatchStep::create([
                        'request_id' => $request->request_id,
                        'step' => $request->step,
                        'type' => $request->type,
                        'admin_id' => Auth::user()->id
                    ]);
                    $data['buyer_dispatch_step_id'] = $dispatchStep->id;
                    $data['step'] = 1;
                    BuyerDispatchDetail::create($data);
                    \App\Request::where('id', $request->request_id)->update(['request_status' => 8]);
                    $logInsert = [

                        'request_id' => $request->request_id,
                        'admin_id' => Auth::user()->id,
                        'action_type' => 9,
                        'reason' => $request->reason

                    ];
                    RequestLog::create($logInsert);
                    DB::commit();
                    return redirect()->route('custom.ordermanagement.purchase');
                }
            }
        } catch (Exception $ex) {

            return $ex->getMessage();
        }
    }

    // Request Payment Status
    public function paymentStatus($requestId)
    {
        $paymentSchedules = SellerAdminPayment::where('request_id', $requestId)->get();
        return view('admin.order-management.buyer-admin-payment', ['request_id' => $requestId, 'sellerAdminPayment' => $paymentSchedules]);
    }

    // Save Payment Status
    public function savePaymentStatus(Request $request)
    {
        // return $request->all();
        try {
            DB::beginTransaction();

            foreach ($request->payment_status as $key => $paymentStatus) {


                $paymentStatusArray = [
                    'date' => dateFormator($request->date),
                    'time' => $request->time,
                    'order_picked_by_details' => $request->order_picked_by_details,
                    'admin_id' => Auth::user()->id,
                    'due_date' => dateFormator($paymentStatus['due_date']),
                    'due_amount' => $paymentStatus['due_amount'],
                    'payment_date' => dateFormator($paymentStatus['payment_date']),
                    'payment_mode' => $paymentStatus['payment_mode'],
                    'paid_amount' => $paymentStatus['paid_amount'],
                    'bank_name' => $paymentStatus['bank_name'],
                    'reference_number' => $paymentStatus['reference_number'],
                    'remarks' => $paymentStatus['remarks'],
                    'request_id' => $request->request_id,

                ];

                BuyerAdminPaymentStatus::create($paymentStatusArray);
            }
            \App\Request::where('id', $request->request_id)->update(['request_status' => 9, 'completed_on' => Carbon::now()]);
            $logInsert = [

                'request_id' => $request->request_id,
                'admin_id' => Auth::user()->id,
                'action_type' => 9,
                'reason' => $request->reason

            ];
            RequestLog::create($logInsert);

            DB::commit();
            return redirect(route('custom.ordermanagement.purchase'))->with(['message' => 'Success', 'type' => 'success']);
        } catch (Exception $ex) {
            return back()->with(['message' => 'Something Went Wrong Please Try Again !', 'type' => 'failed']);
            // if ($validator->fails()) {
            //     dd($validator->errors());
            // }


        }
    }

    // Request Payment Status
    public function updatepaymentStatus($requestId)
    {

        $paymentSchedules = BuyerAdminPaymentStatus::where('request_id', $requestId)->get();
        return view('admin.order-management.update-buyer-admin-payment', ['request_id' => $requestId, 'sellerAdminPayment' => $paymentSchedules]);
    }


    // Save Payment Status
    public function saveUpdatePaymentStatus(Request $request)
    {

        try {
            DB::beginTransaction();

            foreach ($request->payment_status as $key => $paymentStatus) {


                $paymentStatusArray = [
                    'date' => dateFormator($request->date),
                    'time' => $request->time,
                    'order_picked_by_details' => $request->order_picked_by_details,
                    'admin_id' => Auth::user()->id,
                    'due_date' => dateFormator($paymentStatus['due_date']),
                    'due_amount' => $paymentStatus['due_amount'],
                    'payment_date' => $paymentStatus['payment_date'] ? dateFormator($paymentStatus['payment_date']) : null,
                    'payment_mode' => $paymentStatus['payment_mode'],
                    'paid_amount' => $paymentStatus['paid_amount'],
                    'bank_name' => $paymentStatus['bank_name'],
                    'reference_number' => $paymentStatus['reference_number'],
                    'remarks' => $paymentStatus['remarks'],


                ];

                BuyerAdminPaymentStatus::where('id', $paymentStatus['buyer_admin_payment_status_id'])->update($paymentStatusArray);
            }


            DB::commit();
            return redirect(route('custom.ordermanagement.purchase'))->with(['message' => 'Success', 'type' => 'success']);
        } catch (Exception $ex) {
            return back()->with(['message' => 'Something Went Wrong Please Try Again !', 'type' => 'failed']);
        }
    }

    // View Response Buyer Admin Negotiation On Seller Request

    public function viewResponsenegotiationStatus($request_id)
    {
        // dd(1);
        $orderDetails = \App\Request::where('id', $request_id)
            ->with('seller', 'details.scrapForm')
            ->with('quantityUnit:id,unit_name')
            ->first();
        //   dd($orderDetails);

        return view('admin.order-management.buyer-admin-seller-negotiation', ['orderDetails' => $orderDetails]);
    }

    public function saveResponseNegotiation(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'negotiated_price' => 'required',
            'payment_terms' => 'required|array',
            'payment_terms.*.schedule_date' => 'required',
            'payment_terms.*.remarks' => 'nullable',
            'delivery_terms' => 'required|array',
            'delivery_terms.*.schedule_date' => 'required',
            'delivery_terms.*.schedule_time' => 'nullable',
        ], [
            'payment_terms.*.schedule_date.required' => 'Please select date',
            'payment_terms.*.schedule_amount.required' => 'Please enter amount',
            'delivery_terms.*.schedule_date.required' => 'Please select date',
            'delivery_terms.*.schedule_time.required' => 'Please enter time',
        ]);
        try {
            DB::beginTransaction();
            foreach ($request->payment_terms as $key => $paymentTerms) {

                if ($paymentTerms['schedule_date'] != null) {
                    $paymentTermArray = [
                        'admin_id' => Auth::user()->id,
                        'scheduled_date' => dateFormator($paymentTerms['schedule_date']),
                        'scheduled_amount' => $paymentTerms['schedule_amount'],
                        'remarks' => $paymentTerms['remarks'] ?? '',
                        'request_id' => $request->response_id,
                        'negotiated_price' => $request->negotiated_price
                    ];

                    AdminBuyerPayment::create($paymentTermArray);
                }
            }

            // Delivery Terms
            foreach ($request->delivery_terms as $key => $deliveryTerms) {
                if ($deliveryTerms['schedule_date'] != null) {
                    $deliveryTermArray = [
                        'admin_id' => Auth::user()->id,
                        'scheduled_date' => dateFormator($deliveryTerms['schedule_date']),
                        'scheduled_time' => $deliveryTerms['schedule_time'] ?? '',
                        'remarks' => $deliveryTerms['remarks'] ?? '',
                        'delivery_step' => $deliveryTerms['delivery_step'],
                        'request_id' => $request->response_id

                    ];
                    AdminBuyerDelivery::create($deliveryTermArray);
                }
            }
            //   \App\Request::where('request_id', $request->response_id)->update(['negotiated_price' => $request->negotiated_price]);
            // \App\Request::where('id', $request->response_id)->update(['final_price_buyer' => $request->buyers_price, 'request_status' => 6]);
            $request_update = \App\Request::where('id', $request->response_id)
                //->where('user_id', $request->seller_id)
                ->update(['final_price_buyer' => $request->buyers_price, 'request_status' => 5, 'negotiated_quantity' => $request->negotiated_quantity]);
            $logInsert = [

                'request_id' => $request->response_id,
                'admin_id' => Auth::user()->id,
                'action_type' => 5,
                'reason' => $request->reason

            ];
            if ($request_update) {
                RequestLog::create($logInsert);
                DB::commit();
            }
            return redirect()->route('inventory')->with(['message' => 'Success', 'type' => 'success']);
        } catch (Exception $ex) {
            return back()->with(['message' => 'Something Went Wrong Please Try Again !', 'type' => 'failed']);
        }
    }

    // View Response Delivery Status Admin Buyer On Seller Request

    public function viewResponsePickipStatus($request_id)
    {

        return view('admin.order-management.response-seller-pickup', ['productId' => $request_id]);
    }

    // Save Delivery Status Admin Buyer On Seller Request
    public function saveRequestpicking(Request $request)
    {

        try {

            \DB::beginTransaction();
            $insert = [
                'request_id' => $request->productId,
                'date' => sqlDateFormat($request->date),
                'time' => $request->time,
                'admin_id' => Auth::user()->id,
                'order_picked_by_details' => $request->order_picked_by_details,
                'location_of_scrap' => $request->location_of_scrap,
                'vechicle_type' => $request->vechicle_type,
                'vechicle_number' => $request->vechile_no,
                'driver_name' => $request->driver_name,
                'location_of_delivery' => $request->location_of_delivery,
                'driver_mobile_no' => $request->driver_mobile_no,
                'reason' => $request->reason,
                'latitude_of_scrap' => $request->latitude,
                'longitude_of_scrap' => $request->longitude,
                'latitude_of_delivery' => $request->delivery_latitude,
                'longitude_of_delivery' => $request->delivery_longitude,

            ];

            //  dd($insert);
            SellerAdminPickup::create($insert);
            \App\Request::where('id', $request->productId)->update(['delivery_initiated' => Carbon::now(), 'request_status' => 8]);
            $logInsert = [

                'request_id' => $request->productId,
                'admin_id' => Auth::user()->id,
                'action_type' => 8,
                'reason' => $request->reason

            ];
            RequestLog::create($logInsert);

            \DB::commit();

            return redirect()->route('inventory')->with(['message' => 'Success', 'type' => 'success']);
        } catch (Exception $ex) {
            return back()->with(['message' => 'Something Went Wrong Please Try Again !', 'type' => 'failed']);
        }
    }

    // View Response Seller Admin Negotiation On Seller Request

    public function viewResponsePaymentStatus($request_id)
    {
        $paymentSchedules = AdminBuyerPayment::where('request_id', $request_id)->get();
        return view('admin.order-management.buyer-admin-seller-payment', ['request_id' => $request_id, 'payment_schedules' => $paymentSchedules]);
    }

    // Save Payment Status  Buyer On Seller Requests
    public function responsePaymentStatus(Request $request)
    {
        //   dd($request->all());
        try {
            DB::beginTransaction();

            foreach ($request->payment_status as $key => $paymentStatus) {

                if ($paymentStatus['payment_date'] != null) {
                    $paymentStatusArray = [
                        'date' => dateFormator($request->date),
                        'time' => $request->time,
                        'order_picked_by_details' => $request->order_picked_by_details,
                        'admin_id' => Auth::user()->id,
                        'due_date' => dateFormator($paymentStatus['due_date']),
                        'due_amount' => $paymentStatus['due_amount'],
                        'payment_date' => dateFormator($paymentStatus['payment_date']),
                        'payment_mode' => $paymentStatus['payment_mode'],
                        'paid_amount' => $paymentStatus['paid_amount'],
                        'bank_name' => $paymentStatus['bank_name'],
                        'remarks' => $paymentStatus['remarks'],
                        'reference_number' => $paymentStatus['reference_number'],
                        'request_id' => $request->request_id,

                    ];

                    SellerAdminPaymentStatus::create($paymentStatusArray);

                    //   dd($paymentTermArray);
                }
            }
            \App\Request::where('id', $request->request_id)->update(['request_status' => 9, 'completed_on' => Carbon::now()]);
            $logInsert = [

                'request_id' => $request->request_id,
                'admin_id' => Auth::user()->id,
                'action_type' => 9,
                'reason' => $request->reason

            ];
            RequestLog::create($logInsert);

            DB::commit();
            return redirect(route('custom.ordermanagement.purchase'))->with(['message' => 'Success', 'type' => 'success']);
        } catch (Exception $ex) {
            return back()->with(['message' => 'Something Went Wrong Please Try Again !', 'type' => 'failed']);
            // if ($validator->fails()) {
            //     dd($validator->errors());
            // }


        }
    }

    public function customLogDetails($requestId)
    {
        //dd('1');
        try {
            $relations = [
                'buyerDispatchStepsData',
                'buyerDispatchStepsData.buyerDispatchDetailsData'
            ];
            $request_logs = RequestLog::where('request_id', $requestId)->with($relations)->get();
            // dd($request_logs);/
            return view('admin.order-management.buyer-custom-log-details', compact('request_logs'));
        } catch (Exception $ex) {
            return redirect()->back()->with(['message' => 'Something Went Wrong Please Try Again !', 'type' => 'failed']);
        }
    }

    // Log Details Seller Response on Buyer Request

    public function sellerRequestLog($requestId)
    {

        try {
            $relations = [
                'buyerDispatchStepsData',
                'buyerDispatchStepsData.buyerDispatchDetailsData'
            ];
            $request_logs = RequestLog::where('request_id', $requestId)
                ->with($relations)
                ->get();

            return view('admin.order-management.buyer-custom-log-details', compact('request_logs'));
        } catch (Exception $ex) {
            return redirect()->back()->with(['message' => 'Something Went Wrong Please Try Again !', 'type' => 'failed']);
        }
    }
}
