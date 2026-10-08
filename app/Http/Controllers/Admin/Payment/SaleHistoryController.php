<?php

namespace App\Http\Controllers\Admin\Payment;

use App\Exports\SaleHistoryExport;
use App\Http\Controllers\Controller;
use App\Model\SellerPaymentHistory;
use App\Model\SellerProduct;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class SaleHistoryController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {

            try {
                $search = $request->search;
                $saleHistory = SellerProduct::where('status', ACTIVE)
                    ->where('product_status', config('constants.SELLERPRODUCTSTATUS.COMPLETED'))
                    ->whereHas('seller', function ($query) use ($search) {
                        $query->where('name', 'LIKE', '%' . $search . '%');
                        $query->orWhere('email', 'LIKE', '%' . $search . '%');
                        $query->orWhere('company_name', 'LIKE', '%' . $search . '%');
                    });
                if ($request->from_date) {
                    $saleHistory = $saleHistory->whereDate('created_at', '>=', Carbon::parse($request->from_date));
                }
                if ($request->to_date) {
                    $saleHistory = $saleHistory->whereDate('created_at', '<=', Carbon::parse($request->to_date));
                }

                $saleHistory = $saleHistory->orderBy('id', 'DESC')->with('seller', 'scrapType', 'scrapTypeColor', 'quantityUnit:id,unit_name', 'payment.paymentRecievedBy')->paginate(ITEM_PER_PAGE);



                foreach ($saleHistory as $key => $item) {
                    $saleHistory[$key]->created_on = $item->created_at->format('d M Y');
                }

                $count = SellerProduct::where('status', ACTIVE)
                    ->where('product_status', config('constants.SELLERPRODUCTSTATUS.COMPLETED'))->count();
                return response()->json(['data' => $saleHistory, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }

        return view('admin.payment.sale-history');
    }

    public function paymentRecieve(Request $request)
    {
       
        $valid = $request->validate([
            'amount' => 'required',
            'payment_date' => 'required',
            'payment_method' => 'required|string'
        ]);

        // sqlDateFormat($request->validity);
        $product = SellerProduct::where('id', $request->seller_product_id)->first();



        //payment_type == 1 for recieving complete amount
        if ($request->payment_type == 1) { 
            if ($request->amount != $product->remaining_amount) {
                return redirect()->back()->with(['message' => 'Amount must be equal to remaining amount, plz do partial payment !', 'type' => 'failed']);
            }
            SellerProduct::where('id', $request->seller_product_id)->update([
                'paid_amount' => $product->paid_amount ? ($product->remaining_amount + $product->paid_amount) : $product->price,
                'remaining_amount' => 0,
                'payment_status' => ACTIVE
            ]);

            $payment = [
                'seller_product_id' => $request->seller_product_id,
                'payment_date' => sqlDateFormat($request->payment_date),
                'amount' => $request->amount,
                'payment_method' => $request->payment_method,
                'transaction_id' => $request->transaction_id ?? '',
                'accepted_by' => Auth::user()->id,
                'sold_by'=>$request->sold_by,
                'receiver_bank_name'=>$request->receiver_bank_name,
                'receiver_account_holder_name'=>$request->receiver_account_holder_name,
                'receiver_account_number'=>$request->receiver_account_number,
                'receiver_bank_ifsc'=>$request->receiver_bank_ifsc,
                'payer_bank_name'=>$request->payer_bank_name,
                'payer_account_holder_name'=>$request->payer_account_holder_name,
                'payer_account_number'=>$request->payer_account_number,
                'payer_bank_ifsc'=>$request->payer_bank_ifsc,
                'billing_address'=>$request->billing_address,
                'shipping_address'=>$request->shipping_address,

            ];

            SellerPaymentHistory::create($payment);
            return redirect()->back()->with(['message' => 'Payment recieved !', 'type' => 'success']);
        }
        //payment_type == 2 for recieving partial amount
        if ($request->payment_type == 2) {
            if ($request->amount > $product->remaining_amount) {
                return redirect()->back()->with(['message' => 'Amount greater than remaining amount !', 'type' => 'failed']);
            }
            SellerProduct::where('id', $request->seller_product_id)->update([
                'paid_amount' => $product->paid_amount ? ($product->paid_amount + $request->amount) : $request->amount,
                'payment_status' => 2,
                'remaining_amount' => $product->remaining_amount - $request->amount
            ]);
            //get remaining price to update payment status
           $p= SellerProduct::where('id', $request->seller_product_id)->select('id','remaining_amount')->first();
            if($p->remaining_amount==0.0 || $p->remaining_amount==0)
            {
                SellerProduct::where('id', $request->seller_product_id)->update(['payment_status' => 1]);
            }
            $payment = [
                'seller_product_id' => $request->seller_product_id,
                'payment_date' => sqlDateFormat($request->payment_date),
                'amount' => $request->amount,
                'payment_method' => $request->payment_method,
                'transaction_id' => $request->transaction_id ?? '',
                'accepted_by' => Auth::user()->id,
                'sold_by'=>$request->sold_by,
                'receiver_bank_name'=>$request->receiver_bank_name,
                'receiver_account_holder_name'=>$request->receiver_account_holder_name,
                'receiver_account_number'=>$request->receiver_account_number,
                'receiver_bank_ifsc'=>$request->receiver_bank_ifsc,
                'payer_bank_name'=>$request->payer_bank_name,
                'payer_account_holder_name'=>$request->payer_account_holder_name,
                'payer_account_number'=>$request->payer_account_number,
                'payer_bank_ifsc'=>$request->payer_bank_ifsc,
                'billing_address'=>$request->billing_address,
                'shipping_address'=>$request->shipping_address,
            ];
            SellerPaymentHistory::create($payment);
            return redirect()->back()->with(['message' => 'Partial Payment recieved  !', 'type' => 'success']);
        }
        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
    }




    public function saleHistoryExport()
    {
        $purchaseHistory = SellerProduct::where('status', ACTIVE)
            ->where('product_status', config('constants.SELLERPRODUCTSTATUS.COMPLETED'))
            ->with('seller', 'scrapType', 'scrapTypeColor', 'quantityUnit:id,unit_name')
            ->get();

        $arr = [];
        $i = 1;
        foreach ($purchaseHistory as $key => $value) {
            $arr[$key]['serial_no'] = $i++;
            $arr[$key]['name'] =  $value->seller->name;
            $arr[$key]['email'] =  $value->seller->email;
            $arr[$key]['company_name'] =  $value->seller->company_name;
            $arr[$key]['mobile_no'] =  $value->seller->mobile_no;
            $arr[$key]['pan_no'] =  $value->seller->pan_no;
            $arr[$key]['scrap_type'] =  $value->scrapType->scrap_type_name;
            $arr[$key]['scrap_color'] = $value->scrapTypeColor->color_name;
            $arr[$key]['order_id'] = $value->id;
            $arr[$key]['quantity'] = $value->quantity ?? '';
            $arr[$key]['unit'] = $value->quantityUnit ? $value->quantityUnit->unit_name : '';
            $arr[$key]['price'] = $value->price ?? '';
            $arr[$key]['paid_amount'] = $value->paid_amount ?? '';
            $arr[$key]['remaining_amount'] = $value->remaining_amount ?? '';           
            $arr[$key]['payment_status'] = $value->payment_status == 0 ? 'Pending' : ($value->payment_status == 1 ? 'Recieved' : 'Partial');
            $arr[$key]['created_at'] = dateTimeFormat($value->created_at);
        }

        return Excel::download(new  SaleHistoryExport($arr), 'Sale history.xlsx');
    }
}
