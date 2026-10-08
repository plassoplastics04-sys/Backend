<?php

namespace App\Http\Controllers\Admin\OrderManagement;

use DB;
// use Mail;
use Validator;
use App\Admin;
use App\Mail\SendPo;
use App\AdminBuyerDelivery;
use App\AdminBuyerPayment;
use App\AdminBuyerPo;
use App\BuyerAdminPaymentStatus;
use App\Exports\SellerRequestExport;
use App\Http\Controllers\Controller;
use App\Mail\SellerRequestPo;
use App\Model\AdminSellerRating;
use App\Model\Product;
use App\Model\ProductImage;
use App\Model\SellerProduct;
use App\Model\SellerProductImage;
use App\Model\SellerRequestLog;
use App\OfflineSeller;
use App\OfflineUser;
use App\RequestDetail;
use App\RequestImage;
use App\RequestLog;

use App\Seller;
use App\SellerAdminDelivery;
use App\SellerAdminPayment;
use App\SellerAdminPaymentStatus;
use App\SellerAdminPickup;
use App\SellerAdminPo;
use App\User;
use App\ViewBuyerDeliveryDetail;
use App\ViewBuyerDeliveryStep;
use App\ViewBuyerPayment;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Mail;

class SaleRequestController extends Controller
{


    public function changeStatus(Request $request)
    {

        // dd($request->all());
        $product = \App\Request::where('id', $request->productId, $request->productStatus)->first();
        $seller = Seller::select('id', 'device_token', 'user_type')->where('id', $product->seller_id)->first();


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
            // dd($po_status);

            $reject = [
                'request_status' => 10,
                'rejected_at' => Carbon::now()

            ];

            if ($request->productStatus == 0 || $request->productStatus == 1) {
                // if (!$product->validity) {

                //     return redirect()->back()->with(['message' => 'Enter validity of this product in the View Section before complete the process  !', 'type' => 'failed']);
                // }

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
                //return $accept;
                sendFCM('Order accepted successfully !', $seller);

                $insert = [
                    'request_id' =>  $request->productId,
                    'admin_id' => Auth::user()->id,
                    'action_type' => 2,
                    'reason' => $request->reason
                ];
                RequestLog::create($insert);
            } elseif ($request->productStatus == 2) {
                $product->update($initial);
                sendFCM('Initiate Sample success !', $seller);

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
                sendFCM('Sample Status Updated !', $seller);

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
                sendFCM('PO Status Updated !', $po_status);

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
                    'po_date' => dateFormator($request->date),
                    'is_accepted' => $request->poStatus
                ]);
                DB::commit();
            } else {
                $product->update($reject);
                sendFCM('Order rejected !', $seller);
                $insert = [
                    'request_id' =>  $request->productId,
                    'admin_id' => Auth::user()->id,
                    'action_type' => 10,
                    'reason' => $request->reason
                ];
                RequestLog::create($insert);
            }



            // return redirect()->back()->with(['message' => 'Seller Product '  . '  successfully !']);
            return redirect()->back()->with(['message' => 'Seller Product '  . '  successfully !', 'type' => 'success']);
        }
        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
    }

    // Create PO

    public function createPo($requestId)
    {
        // dd(2);
        try {

            $requestData = \App\Request::where('id', $requestId)->first();
            if ($requestData->user_type == 1 && $requestData->request_type == 1) {
                $paymentSchedules = SellerAdminPayment::where('request_id', $requestId)->get();
                $deliverySchedules = SellerAdminDelivery::where('request_id', $requestId)->get();
            } else {

                $paymentSchedules = AdminBuyerPayment::where('request_id', $requestId)->get();
                $deliverySchedules = AdminBuyerDelivery::where('request_id', $requestId)->get();
            }
            $relations = [
                'buyerDispatchStepsData',
                'buyerDispatchStepsData.buyerDispatchDetailsData'
            ];
            $request_logs = RequestLog::where('request_id', $requestId)->with($relations)->get();
            // dd($request_logs);/
            return view('admin.order-management.seller-create-po', compact('paymentSchedules', 'deliverySchedules', 'requestId'));
        } catch (Exception $ex) {
            return redirect()->back()->with(['message' => 'Something Went Wrong Please Try Again !', 'type' => 'failed']);
        }
    }

    // Send Mail To Seller
    public function sendMailSellerRequest(Request $request)
    {
        // dd(123);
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
        $requestLogs = RequestLog::where('request_id', $request->id)->with($relations)->get();
        // dd($requestLogs);

        $firstLog = $requestLogs->first();
        if (!$firstLog || !$firstLog->requestData) {
            return redirect()->back()->with(['message' => 'Request details not found, unable to send PO !', 'type' => 'failed']);
        }

        if ($firstLog->requestData->user_type == 1) {
            $email = optional($firstLog->requestData->seller)->email;
        } else {
            $email = optional($firstLog->requestData->user)->email;
        }

        try {
            // Mail::mailer('smtp1')->to($email)->send(new SellerRequestPo($requestLogs, $paymentSchedules, $deliverySchedules));
            Mail::mailer('smtp')->to('purchase.plant@plasso.in')->send(new SellerRequestPo($requestLogs, $paymentSchedules, $deliverySchedules));
        } catch (\Throwable $ex) {
            \Log::error('Send PO mail failed (seller request)', ['request_id' => $request->id, 'error' => $ex->getMessage()]);

            return redirect()->back()->with(['message' => 'Mail could not be sent, please check the mail server settings !', 'type' => 'failed']);
        }

        // Mail::mailer('smtp1')->to('purchase.plant@plasso.in')->send(new SendPo($requestLogs));
        // Mail::mailer('smtp1')->to($email)->send(new SendPo($requestLogs));
        \App\Request::where('id', $request->id)->update(['request_status' => 6]);

        return redirect()->route('custom.ordermanagement.sale')->with(['message' => 'Success', 'type' => 'success']);
    }


    // Send Mail To Seller
    public function sendMailSeller(Request $request)
    {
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
        $requestLogs = RequestLog::where('request_id', $request->id)->with($relations)->get();

        $firstLog = $requestLogs->first();
        if (!$firstLog || !$firstLog->requestData) {
            return redirect()->back()->with(['message' => 'Request details not found, unable to send PO !', 'type' => 'failed']);
        }

        if ($firstLog->requestData->user_type == 1) {
            $email = optional($firstLog->requestData->seller)->email;
        } else {
            $email = optional($firstLog->requestData->user)->email;
        }

        try {
            // Mail::mailer('smtp1')->to($email)->send(new SendPo($requestLogs, $paymentSchedules, $deliverySchedules));
            // dd($requestLogs);
            Mail::mailer('smtp')->to('purchase.plant@plasso.in')->send(new SendPo($requestLogs, $paymentSchedules, $deliverySchedules));
        } catch (\Throwable $ex) {
            \Log::error('Send PO mail failed (seller)', ['request_id' => $request->id, 'error' => $ex->getMessage()]);

            return redirect()->back()->with(['message' => 'Mail could not be sent, please check the mail server settings !', 'type' => 'failed']);
        }

        // Mail::mailer('smtp1')->to('purchase.plant@plasso.in')->send(new SendPo($requestLogs));
        // Mail::mailer('smtp1')->to($email)->send(new SendPo($requestLogs));
        \App\Request::where('id', $request->id)->update(['request_status' => 6]);

        return redirect()->route('inventory')->with(['message' => 'Success', 'type' => 'success']);
    }

    // Create Po Seller
    public function createPoSeller($requestId)
    {
        try {

            $requestData = \App\Request::where('id', $requestId)->first();
            // dd($requestData);
            if ($requestData->user_type == 1 && $requestData->request_type == 1) {
                $paymentSchedules = SellerAdminPayment::where('request_id', $requestId)->get();
                $deliverySchedules = SellerAdminDelivery::where('request_id', $requestId)->get();
            } else {

                $paymentSchedules = AdminBuyerPayment::where('request_id', $requestId)->get();
                $deliverySchedules = AdminBuyerDelivery::where('request_id', $requestId)->get();
            }
            $relations = [
                'buyerDispatchStepsData',
                'buyerDispatchStepsData.buyerDispatchDetailsData'
            ];
            $request_logs = RequestLog::where('request_id', $requestId)->with($relations)->get();
            // dd($request_logs);/
            return view('admin.order-management.seller-request-create-po', compact('paymentSchedules', 'deliverySchedules', 'requestId'));
        } catch (Exception $ex) {
            return redirect()->back()->with(['message' => 'Something Went Wrong Please Try Again !', 'type' => 'failed']);
        }
    }

    // Request Picking UP Status
    public function pickingupStatus($productId)
    {


        return view('admin.order-management.pickup', ['productId' => $productId]);
    }

    public function saveRequestpicking(Request $request)
    {

        try {

            \DB::beginTransaction();
            $insert = [
                'request_id' => $request->productId,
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
                'latitude_of_scrap' => 12.11,
                'longitude_of_scrap' => 12.11,
                'latitude_of_delivery' => 12.11,
                'longitude_of_delivery' => 12.11,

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

            return redirect()->route('custom.ordermanagement.sale')->with(['message' => 'Success', 'type' => 'success']);
        } catch (Exception $ex) {
            echo "<pre>"; print_r($ex->getMessage()); die;
            return back()->with(['message' => 'Something Went Wrong Please Try Again !', 'type' => 'failed']);
        }
    }

    // Payment Status
    public function paymentStatus($productId)
    {
        $sellerAdminPayment = SellerAdminPayment::where('request_id', $productId)->get();
        $sellerAdminPickup = SellerAdminPickup::where('request_id', $productId)->first();
        return view('admin.order-management.seller-admin-payment', ['productId' => $productId, 'sellerAdminPayment' => $sellerAdminPayment, 'sellerAdminPickup' => $sellerAdminPickup]);
    }

    // Submit Seller Admin Payment Status
    public function saveBuyerPaymentStatus(Request $request)
    {
        try {
            DB::beginTransaction();

            foreach ($request->payment_status as $key => $paymentStatus) {


                $paymentTermArray = [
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
                    'request_id' => $request->productId,

                ];
                SellerAdminPaymentStatus::create($paymentTermArray);
            }
            \App\Request::where('id', $request->productId)->update(['request_status' => 9, 'completed_on' => Carbon::now()]);
            $logInsert = [
                'request_id' => $request->productId,
                'admin_id' => Auth::user()->id,
                'action_type' => 9,
                'reason' => $request->reason

            ];
            RequestLog::create($logInsert);

            DB::commit();
            return redirect(route('custom.ordermanagement.sale'))->with(['message' => 'Success', 'type' => 'success']);
        } catch (Exception $ex) {
            return back()->with(['message' => 'Something Went Wrong Please Try Again !', 'type' => 'failed']);
            // if ($validator->fails()) {
            //     dd($validator->errors());
            // }


        }
    }



    //update Payment Status
    public function updatePaymentStatus($productId)
    {

        $sellerAdminPaymentStatus = SellerAdminPaymentStatus::where('request_id', $productId)->get();
        return view('admin.order-management.update-seller-admin-payment', ['productId' => $productId, 'sellerAdminPayment' => $sellerAdminPaymentStatus]);
    }

    public function updateBuyerPaymentStatus(Request $request)
    {
        // return $request->all();
        try {

            foreach ($request->payment_status as $key => $paymentStatus) {
                $paymentTermArray = [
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
                    'request_id' => $request->productId,

                ];
                SellerAdminPaymentStatus::where('id', $paymentStatus['seller_admin_payment_statuse_id'])->update($paymentTermArray);
            }
            return redirect(route('custom.ordermanagement.sale'))->with(['message' => 'Success', 'type' => 'success']);
        } catch (Exception $ex) {
            return back()->with(['message' => 'Something Went Wrong Please Try Again !', 'type' => 'failed']);
            // if ($validator->fails()) {
            //     dd($validator->errors());
            // }


        }
    }


    public function changeValidity(Request $request)
    {

        $request->validate([
            'validity' => 'required',
            'reason' => 'required|string'
        ]);
        // if ($request->validity != '' && \App\Request::where('id', $request->productId)->update(['validity' => sqlDateFormat($request->validity), 'request_status' => 1])) {
        if ($request->validity != '' && \App\Request::where('id', $request->productId)->update(['validity' => sqlDateFormat($request->validity)])) {

            $insert = [
                'request_id' =>  $request->productId,
                'admin_id' => Auth::user()->id,
                'action_type' => 1,
                'reason' => $request->reason,

            ];
            RequestLog::create($insert);
            return redirect()->route('custom.ordermanagement.sale')->with(['message' => 'Validity changed successfully !', 'type' => 'success']);
        }
        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
    }



    //rating and review for the seller
    public function rating(Request $request)
    {
        // dd($request->all());
        $valid = $request->validate([
            'good_price' => 'required|max:5',
            // 'payment' => 'required|max:5',
            // 'attitude' => 'required|max:5',
            // 'professionalism' => 'required|max:5',
            // 'others' => 'required|max:5',
        ]);

        if ($valid) {
            // $rating = ($request->good_price + $request->payment + $request->attitude + $request->professionalism + $request->others) / 5;
            $valid['rating'] = 4;
            $valid['review'] = $request->review ?? '';
            $valid['seller_id'] = $request->seller_id;
            $valid['request_id'] = $request->request_id;
            $valid['rated_by'] = Auth::user()->id;


            $res = AdminSellerRating::create($valid);

            if ($res) {
                return redirect()->back()->with(['message' => 'Rating & review submitted successfully !', 'type' => 'success']);
            }
            return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
        }
    }

    // //export seller order data
    public function export()
    {


        $sellerProduct = \App\Request::where('user_type', 1)->where('request_type', 1)->with('seller', 'quantityUnit:id,unit_name', 'details.scrapType')->get();

        $arr = [];
        $i = 1;
        foreach ($sellerProduct as $key => $value) {

            $arr[$key]['serial_no'] = $i++;
            $arr[$key]['name'] = $value->seller->name ?? '';
            $arr[$key]['email'] = $value->seller->email ?? '';
            $arr[$key]['company_name'] = $value->seller->company_name ?? '';
            $arr[$key]['mobile_no'] = $value->seller->mobile_no ?? '';
            $arr[$key]['scrap_type'] = $value->details->scrapType->scrap_type_name;
            $arr[$key]['scrap_color'] = $value->details->scrap_color;
            $arr[$key]['application'] = $value->details->application ?? '';
            $arr[$key]['quantity'] = $value->quantity ?? '';
            $arr[$key]['unit'] = $value->quantityUnit ? $value->quantityUnit->unit_name : '';
            $arr[$key]['created_at'] = dateTimeFormat($value->created_at);
        }

        return Excel::download(new SellerRequestExport($arr), 'Seller order request.xlsx');
    }
    // New Custom Sale Request For Seller
    public function getCustomSaleRequest(Request $request)
    {
        if ($request->ajax()) {


            try {
                $search = $request->search;
                $products = \App\Request::where('user_type', 1)->where('request_type', 1)->whereHas('seller', function ($query) use ($search) {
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
                $products = $products->orderBy('id', 'DESC')->with('seller', 'quantityUnit:id,unit_name', 'details.scrapType', 'details.scrapForm')->paginate(ITEM_PER_PAGE);



                foreach ($products as $key => $item) {

                    $products[$key]->created_on = $item->created_at;
                    $admin = Admin::where('id', Auth::user()->id)->with('role')->first();
                    $products[$key]->isAdmin = $admin->role->role_name == 'admin' ? 1 : 0;
                }

                $count = \App\Request::where('user_type', 1)->where('request_type', 1)->count();
                return response()->json(['data' => $products, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }
        return view('admin.order-management.seller-request');
    }
    public function customdetails($productId)
    {
        // dd('1');
        $productDetails = \App\Request::where('id', $productId)
            ->with('seller', 'details', 'details.scrapType', 'requestImages', 'quantityUnit:id,unit_name')
            ->first();

        return view('admin.order-management.seller-request-detail', ['productDetails' => $productDetails]);
    }

    public function customLogDetails($requestId)
    {
        try {

            $request_logs = RequestLog::where('request_id', $requestId)->get();
            return view('admin.order-management.seller-custom-log-details', compact('request_logs'));
        } catch (Exception $ex) {
            return redirect()->back()->with(['message' => 'Something Went Wrong Please Try Again !', 'type' => 'failed']);
        }
    }

    // Failed negotiation Seller
    public function failedSellerNegotiation(Request $request)
    {
        try {
            \App\Request::where('id', $request->order_id)->update(['request_status' => 10, 'rejected_at' => Carbon::now()]);
            $logInsert = [

                'request_id' => $request->order_id,
                'admin_id' => Auth::user()->id,
                'action_type' => 5,
                'reason' => $request->failed_reason

            ];
            RequestLog::create($logInsert);
            return redirect()->route('custom.ordermanagement.sale')->with(['message' => 'Success', 'type' => 'success']);
        } catch (Exception $ex) {
            return back()->with(['message' => 'Something Went Wrong Please Try Again !', 'type' => 'failed']);
        }
    }

    // View Buyer Response In Seller Request
    public function viewResponse(Request $request, $requestId = null)
    {
        // dd($request->all());
        \App\Request::where('request_id', $requestId)->update(['is_seen' => 1]);
        if ($request->ajax()) {

            // it is for marketplace
            if ($request->type == 1) {

                $responses = \App\Request::where('request_id', $request->requestId)->where('request_type', 2)->whereNull('is_assigned')->where('user_type', 2)->with('user', 'details')->get();

                return res(200, 'order response', $responses);
            }

            // It is for Offline Vendor
            if ($request->type == 2) {
                $responses = \App\Request::where('id', $request->requestId)->first();
                $search = $request->search ?? null;
                if ($search)
                    $companyName = User::where('company_name', 'LIKE', '%' . $search . '%')->get();
                $data = [
                    "user" => $companyName ?? [],
                    "remaining_quantity" => $responses->remaining_quantity ?? null
                ];
                return res(200, 'order response', $companyName ?? []);
            }

            if ($request->type == 3) {
                if (isset($request->type) && $request->type == "select_offline") {
                    $order =  \App\Request::where('request_id', $request->requestId)->where('request_type', 2)->whereNotNull('is_assigned')->where('user_type', 2)->with('offlineUser', 'details')->get();
                } else {

                    $order =  \App\Request::where('request_id', $request->requestId)->where('request_type', 2)->whereNotNull('is_assigned')->where('user_type', 2)->with('user', 'details')->get();
                    if (count($order)) {
                        $isAccepted = \App\Request::where('request_id', $request->requestId)->whereIn('request_status', [2, 3, 4, 5, 6, 7, 8, 9])->first();
                        foreach ($order as $response) {
                            $response->is_accepted = $isAccepted ? ($isAccepted->id == $response->id ? 0 : 1) : 0;
                        }
                    }
                }

                return res(200, 'order response', $order);
            }
        }
        return view('admin.order-management.view-response', ['requestId' => $requestId]);
    }
    // Save Response On Buyer Accept Button
    public function saveResponse(Request $request)
    {
        // dd($request->all());

        if (\App\Request::where('id', $request->response_id)->where('user_id', $request->user_id)->update(['is_assigned' => $request->user_id, 'request_status' => 2])) {
            $insert = [
                'request_id' => $request->response_id,
                'admin_id' => Auth::user()->id,
                'action_type' => 1,
                'reason' => $request->reason
            ];
            RequestLog::create($insert);

            return redirect()->back()->with(['message' => 'Success', 'type' => 'success']);
        }
    }

    // View Response Statuses (buyer)
    public function changeResponse(Request $request)
    {
        try {

            if ($request->type == 'offline') {

            $response = \App\Request::where('id', $request->response_id)->first();

                $exist = \App\Request::where('request_id', $request->response_id)
                    ->where('user_id', $request->user_id)
                    ->where('user_type', 2)
                    ->where('request_type', 2)
                    ->first();
                if ($exist) {
                    return back()->with(['tab' => 2, 'message' => 'We have received your Request for this item. You may make another.', 'type' => 'failed']);
                }

                $requestDetails = \App\Request::where('id', $request->response_id)
                    ->with('details')
                    ->first();



                $data = [
                    'user_id' => $request->user_id,
                    'user_type' => 2,
                    'request_id' => $request->response_id,
                    'request_type' => 2,
                    'quantity' => $requestDetails->quantity,
                    'quantity_unit_id' => $requestDetails->quantity_unit_id,
                    'price' => $requestDetails->price,
                    'latitude' => $requestDetails->latitude,
                    'longitude' => $requestDetails->longitude,
                    'is_assigned' => $request->user_id
                ];
                DB::beginTransaction();
        \App\Request::where('id', $response->id)->update(['isProcess' => 1]);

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

            if (isset($request->response_id) && ($request->response_id != '')) {
                $responseId = $request->response_id;
            } elseif (isset($request->responseId) && ($request->responseId != '')) {
                $responseId = $request->responseId;
            }
            $response = \App\Request::where('id', $responseId)->first();
             $updateProcess000 = \App\Request::where('id', $responseId)->first();
             $detail = \App\Request::where('id', $response->request_id)->first();
            // dd($updateProcess000);
            // dd($updateProcess000);
               if($request->type == 'rejected_buyer'){
                $updateProcess000->isProcess = 1;
             }else{
                $updateProcess000->isProcess = 2;
                
             }
        $updateProcess000->save();
             
            // dd($response);
            // dd($response->request_id);
            $update_neg_quantity = \App\Request::where('id', $response->request_id)->first();
            // dd($update_neg_quantity);
            //for initialsample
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

                if ($update_neg_quantity->remaining_quantity == 0 || $update_neg_quantity->remaining_quantity == null || $update_neg_quantity->remaining_quantity == '') {
                    // dd(1);
                    $update_remaining_quantity = $update_neg_quantity->quantity - $response->negotiated_quantity;
                    // if($update_remaining_quantity == 0) {
                    // $update_neg_quantity = \App\Request::where('id', $response->request_id)->update(['is_sold' => 1]);

                    // }
                    $update_neg_quantity = \App\Request::where('id', $response->request_id)->update(['remaining_quantity' => $update_remaining_quantity]);

                } else {
                    $update_remaining_quantity = $update_neg_quantity->remaining_quantity - $response->negotiated_quantity;
                    // dd($update_remaining_quantity);
                    // if($update_remaining_quantity == 0) {
                    // $update_neg_quantity = \App\Request::where('id', $response->request_id)->update(['is_sold' => 1]);

                    // }
                    $update_neg_quantity = \App\Request::where('id', $response->request_id)->update(['remaining_quantity' => $update_remaining_quantity]);
                }
            }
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
            // dd($po_status);


            if (isset($request->type) && ($request->type == 'selected_buyer_accept')) {
                $requestUpdate = \App\Request::where('id', $responseId)->first();
                 // dd($requestUpdate);
            \App\Request::where('id', $responseId)->update(['isProcess' => 1]);
                $arrayData = [
                    'request_status' => 1,
                    'accepted_at' => Carbon::now(),
                    'is_assigned' => $request->user_id,
                ];
                $requestUpdate->update($arrayData);
                $insert = [
                    'request_id' => $responseId,
                    'admin_id' => Auth::user()->id,
                    'action_type' => 1,
                    'reason' => $request->reason
                ];
                RequestLog::create($insert);
            } // For Accept to accepted
            if (isset($request->type) && ($request->type == 'selected_buyer')) {
                $requestUpdate = \App\Request::where('id', $responseId)->first();


                // dd($responseId,$requestUpdate); 
                $requestDetails = RequestDetail::where('request_id', $responseId)->first();
                if (in_array($requestDetails->scrap_form_id, [1, 2])) {
                    $arrayData = [
                        'request_status' => 4,
                        'accepted_at' => Carbon::now(),
                        'in_process' => Carbon::now()
                    ];
                    $requestUpdate->update($arrayData);
                } else {
                    $arrayData = [
                        'request_status' => 2,
                        'accepted_at' => Carbon::now(),
                        'in_process' => Carbon::now()

                    ];

                    $requestUpdate->update($arrayData);
                }
            }
            // Rejected Buyer
            elseif (isset($request->type) && ($request->type == 'rejected_buyer')) {
                $requestUpdate = \App\Request::where('id', $responseId)->first();
                $requestDetails = RequestDetail::where('request_id', $responseId)->first();
                if (in_array($requestDetails->scrap_form_id, [1, 2])) {
                    $arrayData = [
                        'request_status' => 10,
                        'isProcess'=>1,
                        'rejected_at'    => Carbon::now()
                    ];
                    $requestUpdate->update($arrayData);
                } else {
                    $arrayData = [
                        'request_status' => 10,
                        'isProcess'=>1,
                        'rejected_at'    => Carbon::now()

                    ];

                    $requestUpdate->update($arrayData);
                }
            }
            // For Sample Status
            elseif ($response->request_status == 2) {
                $response->update(['request_status' => 3]);
                $insert = [
                    'request_id' => $responseId,
                    'admin_id' => Auth::user()->id,
                    'action_type' => 2,
                    'reason' => $request->reason
                ];
                RequestLog::create($insert);
            } elseif ($response->request_status == 3) {

                $response->update($sample_status);
                $insert = [
                    'request_id' =>  $responseId,
                    'admin_id' => Auth::user()->id,
                    'action_type' => 3,
                    'reason' => $request->reason,
                    'is_accepted' => $request->sampleStatus
                ];
                RequestLog::create($insert);
            } elseif ($response->request_status == 6) {
                $detail->reserved_quantity = $updateProcess000->negotiated_quantity + $detail->reserved_quantity;
                // $detail->sold_quantity = $detail->sold_quantity+$updateProcess000->negotiated_quantity;
                $detail->save();

                DB::beginTransaction();
                $response->update($po_status);
                sendFCM('PO Status Updated !', $po_status);

                $insert = [
                    'request_id' =>  $responseId,
                    'admin_id' => Auth::user()->id,
                    'action_type' => 6,
                    'reason' => $request->reason,
                    'is_accepted' => $request->poStatus
                ];
                RequestLog::create($insert);
                AdminBuyerPo::create([
                    'request_id' => $responseId,
                    'admin_id' => auth()->id(),
                    'po_number' => $request->po_no,
                    'po_date' => sqlDateFormat($request->date),
                    'is_accepted' => $request->poStatus
                ]);
                DB::commit();
            }
            if ($request->ajax()) {
                return res_success('success');
            } else {

                // return redirect()->route('buyer.view.response', ['request_id' => $response->request_id])->with(['message' => 'Status changed']);
                return redirect()->route('buyer.view.response', ['request_id' => $response->request_id])->with(['message' => 'Status changed', 'type' => 'success']);
            }
        } catch (Exception $ex) {
            // dd($ex);
            return $ex->getMessage();
        }
    }
        public function changeResponseResponded(Request $request)
    {
        // dd($request->all());
        try {

            if ($request->type == 'offline') {
            $response = \App\Request::where('id', $request->response_id)->first();

                $exist = \App\Request::where('request_id', $request->response_id)
                    ->where('user_id', $request->user_id)
                    ->where('user_type', 2)
                    ->where('request_type', 2)
                    ->first();
                if ($exist) {
                    return back()->with(['tab' => 2, 'message' => 'We have received your Request for this item. You may make another.', 'type' => 'failed']);
                }

                $requestDetails = \App\Request::where('id', $request->response_id)
                    ->with('details')
                    ->first();



                $data = [
                    'user_id' => $request->user_id,
                    'user_type' => 2,
                    'request_id' => $request->response_id,
                    'request_type' => 2,
                    'quantity' => $requestDetails->quantity,
                    'quantity_unit_id' => $requestDetails->quantity_unit_id,
                    'price' => $requestDetails->price,
                    'latitude' => $requestDetails->latitude,
                    'longitude' => $requestDetails->longitude,
                    'is_assigned' => $request->user_id
                ];
                DB::beginTransaction();
        \App\Request::where('id', $response->id)->update(['isProcess' => 1]);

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


            if (isset($request->response_id) && ($request->response_id != '')) {
                $responseId = $request->response_id;
            } elseif (isset($request->responseId) && ($request->responseId != '')) {
                $responseId = $request->responseId;
            }
            $response = \App\Request::where('id', $responseId)->first();
             $updateProcess000 = \App\Request::where('id', $responseId)->first();
            // dd($updateProcess000);
             if($request->type == 'rejected_buyer'){
                $updateProcess000->isProcess = 1;
             }else{
                $updateProcess000->isProcess = 2;
             }
              
        $updateProcess000->save();
            // dd($response);
            // dd($response->request_id);
            $update_neg_quantity = \App\Request::where('id', $response->request_id)->first();
            // dd($update_neg_quantity);
            //for initialsample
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

                if ($update_neg_quantity->remaining_quantity == 0 || $update_neg_quantity->remaining_quantity == null || $update_neg_quantity->remaining_quantity == '') {
                    // dd(1);
                    $update_remaining_quantity = $update_neg_quantity->quantity - $response->negotiated_quantity;
                    // if($update_remaining_quantity == 0) {
                    // $update_neg_quantity = \App\Request::where('id', $response->request_id)->update(['is_sold' => 1]);

                    // }
                    $update_neg_quantity = \App\Request::where('id', $response->request_id)->update(['remaining_quantity' => $update_remaining_quantity]);

                } else {
                    $update_remaining_quantity = $update_neg_quantity->remaining_quantity - $response->negotiated_quantity;
                    // dd($update_remaining_quantity);
                    // if($update_remaining_quantity == 0) {
                    // $update_neg_quantity = \App\Request::where('id', $response->request_id)->update(['is_sold' => 1]);

                    // }
                    $update_neg_quantity = \App\Request::where('id', $response->request_id)->update(['remaining_quantity' => $update_remaining_quantity]);
                }
            }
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
            // dd($po_status);


            if (isset($request->type) && ($request->type == 'selected_buyer_accept')) {
                $requestUpdate = \App\Request::where('id', $responseId)->first();
                 // dd($requestUpdate);
            \App\Request::where('id', $responseId)->update(['isProcess' => 1]);
                $arrayData = [
                    'request_status' => 1,
                    'accepted_at' => Carbon::now(),
                    'is_assigned' => $request->user_id,
                ];
                $requestUpdate->update($arrayData);
                $insert = [
                    'request_id' => $responseId,
                    'admin_id' => Auth::user()->id,
                    'action_type' => 1,
                    'reason' => $request->reason
                ];
                RequestLog::create($insert);
            } // For Accept to accepted
            if (isset($request->type) && ($request->type == 'selected_buyer')) {
                $requestUpdate = \App\Request::where('id', $responseId)->first();


                // dd($responseId,$requestUpdate); 
                $requestDetails = RequestDetail::where('request_id', $responseId)->first();
                if (in_array($requestDetails->scrap_form_id, [1, 2])) {
                    $arrayData = [
                        'request_status' => 4,
                        'accepted_at' => Carbon::now(),
                        'in_process' => Carbon::now()
                    ];
                    $requestUpdate->update($arrayData);
                } else {
                    $arrayData = [
                        'request_status' => 2,
                        'accepted_at' => Carbon::now(),
                        'in_process' => Carbon::now()

                    ];

                    $requestUpdate->update($arrayData);
                }
            }
            // Rejected Buyer
            elseif (isset($request->type) && ($request->type == 'rejected_buyer')) {
                $requestUpdate = \App\Request::where('id', $responseId)->first();
                $requestDetails = RequestDetail::where('request_id', $responseId)->first();
                if (in_array($requestDetails->scrap_form_id, [1, 2])) {
                    $arrayData = [
                        'request_status' => 10,
                        'isProcess'=>1,
                        'rejected_at'    => Carbon::now()
                    ];
                    $requestUpdate->update($arrayData);
                } else {
                    $arrayData = [
                        'request_status' => 10,
                        'isProcess'=>1,
                        'rejected_at'    => Carbon::now()

                    ];

                    $requestUpdate->update($arrayData);
                }
            }
            // For Sample Status
            elseif ($response->request_status == 2) {
                $response->update(['request_status' => 3]);
                $insert = [
                    'request_id' => $responseId,
                    'admin_id' => Auth::user()->id,
                    'action_type' => 2,
                    'reason' => $request->reason
                ];
                RequestLog::create($insert);
            } elseif ($response->request_status == 3) {

                $response->update($sample_status);
                $insert = [
                    'request_id' =>  $responseId,
                    'admin_id' => Auth::user()->id,
                    'action_type' => 3,
                    'reason' => $request->reason,
                    'is_accepted' => $request->sampleStatus
                ];
                RequestLog::create($insert);
            } elseif ($response->request_status == 6) {

                DB::beginTransaction();
                $response->update($po_status);
                sendFCM('PO Status Updated !', $po_status);

                $insert = [
                    'request_id' =>  $responseId,
                    'admin_id' => Auth::user()->id,
                    'action_type' => 6,
                    'reason' => $request->reason,
                    'is_accepted' => $request->poStatus
                ];
                RequestLog::create($insert);
                AdminBuyerPo::create([
                    'request_id' => $responseId,
                    'admin_id' => auth()->id(),
                    'po_number' => $request->po_no,
                    'po_date' => sqlDateFormat($request->date),
                    'is_accepted' => $request->poStatus
                ]);
                DB::commit();
            }
            if ($request->ajax()) {
                return res_success('success');
            } else {

                // return redirect()->route('buyer.view.response', ['request_id' => $response->request_id])->with(['message' => 'Status changed']);
                return redirect()->back()->with(['message' => 'Status changed']);;

            }
        } catch (Exception $ex) {
            // dd($ex);
            return $ex->getMessage();
        }
    }

    // View Response Statuses (buyer)
    public function selectOfflineBuyer(Request $request)
    {

        try {
            if (isset($request->response_id) && ($request->response_id != '')) {
                $responseId = $request->response_id;
            } elseif (isset($request->responseId) && ($request->responseId != '')) {
                $responseId = $request->responseId;
            }
            $response = \App\Request::where('id', $responseId)->first();
            //for initialsample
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
            // dd($po_status);


            if (isset($request->type) && ($request->type == 'selected_buyer_accept')) {
                $requestUpdate = \App\Request::where('id', $responseId)->first();
                $arrayData = [
                    'request_status' => 1,
                    'is_assigned' => $request->user_id,
                ];
                $requestUpdate->update($arrayData);
                $insert = [
                    'request_id' => $responseId,
                    'admin_id' => Auth::user()->id,
                    'action_type' => 1,
                    'reason' => $request->reason
                ];
                RequestLog::create($insert);
                // return ['status' => 200];
            } // For Accept to accepted
            if (isset($request->type) && ($request->type == 'selected_buyer')) {
                $requestUpdate = \App\Request::where('id', $responseId)->first();
                $arrayData = [
                    'request_status' => 2,

                ];
                $requestUpdate->update($arrayData);
            } // For Sample Status
            elseif ($response->request_status == 2) {
                $response->update(['request_status' => 3]);
                $insert = [
                    'request_id' => $responseId,
                    'admin_id' => Auth::user()->id,
                    'action_type' => 2,
                    'reason' => $request->reason
                ];
                RequestLog::create($insert);
            } elseif ($response->request_status == 3) {

                $response->update($sample_status);
                $insert = [
                    'request_id' =>  $responseId,
                    'admin_id' => Auth::user()->id,
                    'action_type' => 3,
                    'reason' => $request->reason,
                    'is_accepted' => $request->sampleStatus
                ];
                RequestLog::create($insert);
            } elseif ($response->request_status == 6) {

                DB::beginTransaction();
                $response->update($po_status);
                sendFCM('PO Status Updated !', $po_status);

                $insert = [
                    'request_id' =>  $responseId,
                    'admin_id' => Auth::user()->id,
                    'action_type' => 6,
                    'reason' => $request->reason,
                    'is_accepted' => $request->poStatus
                ];
                RequestLog::create($insert);
                AdminBuyerPo::create([
                    'request_id' => $responseId,
                    'admin_id' => auth()->id(),
                    'po_number' => $request->po_no,
                    'po_date' => sqlDateFormat($request->date),
                    'is_accepted' => $request->poStatus
                ]);
                DB::commit();
            }

            if (isset($request->type) && ($request->type == 'select_offline')) {
            }


            if ($request->ajax()) {
                return ['status' => 200];
            } else {

                return redirect()->route('buyer.view.response', ['request_id' => $response->request_id])->with(['message' => 'Status changed', 'type' => 'success']);
            }
        } catch (Exception $ex) {
            // dd($ex);
            return $ex->getMessage();
        }
    }


    // View Response Buyer Admin Negotiation On Seller Request

    public function viewResponsenegotiationStatus($request_id)
    {
        // dd(1);
        $orderDetails = \App\Request::where('id', $request_id)
            ->with('user')
            ->with('quantityUnit:id,unit_name')
            ->first();



        return view('admin.order-management.seller-admin-buyer-negotiation', ['orderDetails' => $orderDetails]);
    }

    // Save Response Negotioation In view Response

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
                        'scheduled_date' => date("Y-m-d", strtotime(str_replace('/', '-', $paymentTerms['schedule_date']))),
                        'scheduled_amount' => $paymentTerms['schedule_amount'],
                        'remarks' => $paymentTerms['remarks'] ?? '',
                        'request_id' => $request->response_id,
                        'negotiated_price' => $request->negotiated_price,
                        'negotiated_quantity' => $request->negotiated_quantity
                    ];

                    AdminBuyerPayment::create($paymentTermArray);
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
                        'request_id' => $request->response_id

                    ];
                    AdminBuyerDelivery::create($deliveryTermArray);
                }
            }
            //   \App\Request::where('request_id', $request->response_id)->update(['negotiated_price' => $request->negotiated_price]);
            \App\Request::where('id', $request->response_id)->update(['final_price_buyer' => $request->buyers_price, 'request_status' => 5, 'negotiated_quantity' => $request->negotiated_quantity, 'gst_tax' => $request->gst_tax]);
            $logInsert = [

                'request_id' => $request->response_id,
                'admin_id' => Auth::user()->id,
                'action_type' => 4,
                'reason' => $request->reason

            ];
            RequestLog::create($logInsert);
            DB::commit();
            return redirect()->route('inventory')->with(['message' => 'Success', 'type' => 'success']);
        } catch (Exception $ex) {
            return back()->with(['message' => 'Something Went Wrong Please Try Again !', 'type' => 'failed']);
        }
    }

    // View Response Delivery Status Admin Buyer On Seller Request

    public function viewResponseDeliveryStatus($request_id)
    {
        // dd('viewResponseDeliveryStatus');
        $dispatchStep = ViewBuyerDeliveryStep::where('request_id', $request_id)->first();
        // dd($request_id);
        if (!$dispatchStep) {
            //for first/initial step
            return view('admin.order-management.delivery-details-step-1', ['request_id' => $request_id]);
        } else {
            if ($dispatchStep->step == 1) {
                return view('admin.order-management.delivery-details-step-2', ['request_id' => $request_id, 'dispatch_step_id' => $dispatchStep->id]);
            } elseif ($dispatchStep->step == 2) {
                return view('admin.order-management.delivery-details-step-3', ['request_id' => $request_id, 'dispatch_step_id' => $dispatchStep->id]);
            } elseif ($dispatchStep->step == 3) {
                return view('admin.order-management.delivery-details-step-4', ['request_id' => $request_id, 'dispatch_step_id' => $dispatchStep->id]);
            } elseif ($dispatchStep->step == 4) {
                return view('admin.order-management.delivery-details-step-5', ['request_id' => $request_id, 'dispatch_step_id' => $dispatchStep->id]);
            }
        }
    }

    // Save Delivery Status Admin Buyer On Seller Request
    public function savedeliveryDetails(Request $request)
    {
        if ($request->type == 1) {
            \App\Request::where('id', $request->request_id)->update(['delivery_initiated' => Carbon::now(), 'request_status' => 7]);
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
                \App\Request::where('id', $request->request_id)->update(['delivery_initiated' => Carbon::now(), 'request_status' => 7]);
            } elseif ($request->step == 2) {
                \App\Request::where('id', $request->request_id)->update(['delivery_initiated' => Carbon::now(), 'request_status' => 7]);
            }
        } else {
            \App\Request::where('id', $request->request_id)->update(['delivery_initiated' => Carbon::now(), 'request_status' => 7]);
            $data = $request->validate([
                'vehicle_type' => 'required',
                'vechile_no' => 'required',
                'driver_name' => 'required',
                'driver_mobile_no' => 'required',
            ]);
        }
        try {
            if ($request->type == 1) {
                \App\Request::where('id', $request->request_id)->update(['delivery_initiated' => Carbon::now(), 'request_status' => 7]);

                if ($request->step == 1) {
                    $dispatchStep =  ViewBuyerDeliveryStep::create([
                        'request_id' => $request->request_id,
                        'step' => $request->step,
                        'type' => $request->type,
                        'admin_id' => Auth::user()->id
                    ]);
                    $data['view_buyer_delivery_step_id'] = $dispatchStep->id;
                    $data['date'] = dateFormator($request->date);
                    $data['step'] = $request->step;
                    ViewBuyerDeliveryDetail::create($data);
                    return redirect()->route('inventory');
                } elseif ($request->step == 2) {
                    \App\Request::where('id', $request->request_id)->update(['delivery_initiated' => Carbon::now(), 'request_status' => 7]);
                    ViewBuyerDeliveryStep::where('id', $request->dispatch_step_id)->update(['step' => $request->step]);
                    ViewBuyerDeliveryDetail::create([
                        'view_buyer_delivery_step_id' => $request->dispatch_step_id,
                        'date' => dateFormator($request->date),
                        'step' => $request->step,
                        'time' => $request->time,
                        'vehicle_location' => $request->vehicle_location ?? null,
                        'reason' => $request->reason
                    ]);
                    return redirect()->route('inventory');
                } elseif ($request->step == 3) {
                    \App\Request::where('id', $request->request_id)->update(['delivery_initiated' => Carbon::now(), 'request_status' => 7]);
                    ViewBuyerDeliveryStep::where('id', $request->dispatch_step_id)->update(['step' => $request->step]);
                    ViewBuyerDeliveryDetail::create([
                        'view_buyer_delivery_step_id' => $request->dispatch_step_id,
                        'date' => dateFormator($request->date),
                        'step' => $request->step,
                        'time' => $request->time,
                        'exp_complete_date' => dateFormator($request->exp_complete_date),
                        'exp_complete_time' => $request->exp_complete_time,
                        'reason' => $request->reason
                    ]);
                    return redirect()->route('inventory');
                } elseif ($request->step == 4) {
                    \App\Request::where('id', $request->request_id)->update(['delivery_initiated' => Carbon::now(), 'request_status' => 7]);
                    ViewBuyerDeliveryStep::where('id', $request->dispatch_step_id)->update(['step' => $request->step]);
                    ViewBuyerDeliveryDetail::create([
                        'view_buyer_delivery_step_id' => $request->dispatch_step_id,
                        'date' => dateFormator($request->date),
                        'step' => $request->step,
                        'time' => $request->time,
                        'reason' => $request->reason
                    ]);
                    return redirect()->route('inventory');
                } elseif ($request->step == 5) {
                   \App\Request::where('id', $request->request_id)->update(['delivery_initiated' => Carbon::now(), 'request_status' => 7]);
                     $fetchedData =   \App\Request::where('id', $request->request_id)->first();

                   $fetch =  \App\Request::where('id', $fetchedData->request_id)->first();
                  if($fetch->remaining_quantity == 0){
                   $fetch->is_sold =  1;
                   $fetch->save();
        // dd($fetch);
                     
                  }
                   $fetchedData2 =   \App\Request::where('id', $fetchedData->request_id)->first();

                    $remainingQuantity = $fetchedData2->reserved_quantity - $fetchedData->negotiated_quantity;
                    $soldQuantity = $fetchedData->negotiated_quantity + $fetch->sold_quantity;
                  echo "<pre>";print_r($fetchedData->negotiated_quantity); echo "<br>";
                  echo "<pre>";print_r($fetch->sold_quantity); echo "<br>";
                  // die;
                    $fetch->reserved_quantity = $remainingQuantity;
                    $fetch->sold_quantity = $soldQuantity;

                    $fetch->save();
                    DB::beginTransaction();
                    ViewBuyerDeliveryStep::where('id', $request->dispatch_step_id)->update(['step' => $request->step]);
                    ViewBuyerDeliveryDetail::create([
                        'view_buyer_delivery_step_id' => $request->dispatch_step_id,
                        'date' => dateFormator($request->date),
                        'step' => $request->step,
                        'time' => $request->time,
                        'exp_complete_date' => dateFormator($request->exp_complete_date),
                        'exp_complete_time' => $request->exp_complete_time,
                        'reason' => $request->reason
                    ]);
                    \App\Request::where('id', $request->request_id)->update(['request_status' => 8]);
                    DB::commit();
                    return redirect()->route('inventory');
                } else {
                    \App\Request::where('id', $request->request_id)->update(['delivery_initiated' => Carbon::now(), 'request_status' => 8]);

                  $fetchedData =   \App\Request::where('id', $request->request_id);
                  if($fetchedData->remaining_quantity == 0){
                    \App\Request::where('id', $request->request_id)->update(['is_sold' => 1]);
                  }
                    //for other type dispatch details
                    DB::beginTransaction();
                    $dispatchStep =  ViewBuyerDeliveryDetail::create([
                        'request_id' => $request->request_id,
                        'step' => $request->step,
                        'type' => $request->type,
                        'admin_id' => Auth::user()->id
                    ]);
                    $data['view_buyer_delivery_step_id'] = $dispatchStep->id;
                    $data['step'] = 1;
                    ViewBuyerDeliveryDetail::create($data);
                    \App\Request::where('id', $request->request_id)->update(['delivery_initiated' => Carbon::now(), 'request_status' => 8]);
                    DB::commit();
                    return redirect()->route('inventory');
                }
            }
        } catch (Exception $ex) {
            return $ex->getMessage();
        }
    }

    // View Response Buyer Admin Negotiation On Seller Request

    public function viewResponsePaymentStatus($request_id)
    {
        $paymentSchedules = AdminBuyerPayment::where('request_id', $request_id)->get();
        return view('admin.order-management.seller-admin-buyer-payment', ['request_id' => $request_id, 'payment_schedules' => $paymentSchedules]);
    }

    // Save Payment Status  Buyer On Seller Requests
    public function saveViewBuyerPaymentStatus(Request $request)
    {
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
                        'reference_number' => $paymentStatus['reference_number'],
                        'remarks' => $paymentStatus['remarks'],
                        'request_id' => $request->request_id,

                    ];

                    ViewBuyerPayment::create($paymentStatusArray);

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
            return redirect(route('inventory'))->with(['message' => 'Success', 'type' => 'success']);
        } catch (Exception $ex) {
            return back()->with(['message' => 'Something Went Wrong Please Try Again !', 'type' => 'failed']);
        }
    }
}
