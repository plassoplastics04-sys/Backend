<?php

namespace App\Http\Controllers\Admin\Payment;

use App\Exports\PurchaseHistoryExport;
use App\Http\Controllers\Controller;
use App\Model\BuyerPaymentHistory;
use App\Model\Order;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class PurchaseHistoryController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            try {
                $search = $request->search;
                $purchaseHistory = Order::where('status', ACTIVE)
                    ->where('order_status', config('constants.ORDERSTATUS.DELIVERED'))
                    ->whereHas('user', function ($query) use ($search) {
                        $query->where('name', 'LIKE', '%' . $search . '%');
                        $query->orWhere('email', 'LIKE', '%' . $search . '%');
                        $query->orWhere('company_name', 'LIKE', '%' . $search . '%');
                        $query->orWhere('mobile_no', 'LIKE', '%' . $search . '%');
                    });
                if ($request->from_date) {
                    $purchaseHistory = $purchaseHistory->whereDate('created_at', '>=', Carbon::parse($request->from_date));
                }
                if ($request->to_date) {
                    $purchaseHistory = $purchaseHistory->whereDate('created_at', '<=', Carbon::parse($request->to_date));
                }
                if ($request->status) {
                    $purchaseHistory = $purchaseHistory->where('status', $request->status);
                }

                $purchaseHistory = $purchaseHistory->orderBy('id', 'DESC')
                    ->with('user', 'product.scrapType', 'product.scrapTypeColor')
                    ->with('scrapType', 'scrapTypeColor', 'rating')
                    ->with('quantityUnit:id,unit_name', 'payment.paymentRecievedBy')
                    ->paginate(ITEM_PER_PAGE);



                foreach ($purchaseHistory as $key => $item) {
                    $purchaseHistory[$key]->created_on = $item->created_at->format('d M Y');
                }

                $count = Order::where('status', ACTIVE)
                    ->where('order_status', config('constants.ORDERSTATUS.DELIVERED'))->count();
                return response()->json(['data' => $purchaseHistory, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }

        return view('admin.payment.purchase-history');
    }


    public function paymentRecieve(Request $request)
    {
        $valid = $request->validate([
            'amount' => 'required',
            'payment_date' => 'required',
            'payment_method' => 'required|string'
        ]);

        // sqlDateFormat($request->validity);
        $order = Order::where('id', $request->order_id)->first();




        if ($request->payment_type == 1) {
            if($request->amount != $order->remaining_amount)
            {
                return redirect()->back()->with(['message' => 'Amount must be equal to remaining amount, plz do partial payment !', 'type' => 'failed']);
    
    
            }
            Order::where('id', $request->order_id)->update([
                'paid_amount' => $order->paid_amount ? ($order->remaining_amount + $order->paid_amount) : $order->price,
                'remaining_amount' => 0,
                'payment_status' => ACTIVE
            ]);

            $payment = [
                'order_id' => $request->order_id,
                'payment_date' => sqlDateFormat($request->payment_date),
                'amount' => $request->amount,
                'payment_method' => $request->payment_method,
                'transaction_id' => $request->transaction_id ?? '',
                'accepted_by' => Auth::user()->id,
                'paid_to'=>$request->paid_to,
                'receiver_bank_name'=>$request->receiver_bank_name,
                'receiver_account_holder_name'=>$request->receiver_account_holder_name,
                'receiver_account_number'=>$request->receiver_account_number,
                'receiver_bank_ifsc'=>$request->receiver_bank_ifsc,
                'payer_bank_name'=>$request->payer_bank_name,
                'payer_account_holder_name'=>$request->payer_account_holder_name,
                'payer_account_number'=>$request->payer_account_number,
                'payer_bank_ifsc'=>$request->payer_bank_ifsc,                
            ];

            BuyerPaymentHistory::create($payment);
            return redirect()->back()->with(['message' => 'Payment recieved !', 'type' => 'success']);
        }
        if ($request->payment_type == 2) {
            if ($request->amount > $order->remaining_amount) {
                return redirect()->back()->with(['message' => 'Amount greater than remaining amount !', 'type' => 'failed']);
            }
            Order::where('id', $request->order_id)->update([
                'paid_amount' => $order->paid_amount ? ($order->paid_amount + $request->amount) : $request->amount,
                'payment_status' => 2,
                'remaining_amount' => $order->remaining_amount - $request->amount
            ]);
             //get remaining price to update payment status
           $p= Order::where('id', $request->order_id)->select('id','remaining_amount')->first();
           if($p->remaining_amount==0.0 || $p->remaining_amount==0)
           {
            Order::where('id', $request->order_id)->update(['payment_status' => 1]);
           }
            $payment = [
                'order_id' => $request->order_id,
                'payment_date' => sqlDateFormat($request->payment_date),
                'amount' => $request->amount,
                'payment_method' => $request->payment_method,
                'transaction_id' => $request->transaction_id ?? '',
                'accepted_by' => Auth::user()->id,
                'paid_to'=>$request->paid_to,
                'receiver_bank_name'=>$request->receiver_bank_name,
                'receiver_account_holder_name'=>$request->receiver_account_holder_name,
                'receiver_account_number'=>$request->receiver_account_number,
                'receiver_bank_ifsc'=>$request->receiver_bank_ifsc,
                'payer_bank_name'=>$request->payer_bank_name,
                'payer_account_holder_name'=>$request->payer_account_holder_name,
                'payer_account_number'=>$request->payer_account_number,
                'payer_bank_ifsc'=>$request->payer_bank_ifsc,                
            ];
            BuyerPaymentHistory::create($payment);
            return redirect()->back()->with(['message' => 'Partial Payment recieved  !', 'type' => 'success']);
        }
        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
    }


    public function purchaseHistoryExport()
    {
        $purchaseHistory = Order::where('status', ACTIVE)
            ->where('order_status', config('constants.ORDERSTATUS.DELIVERED'))
            ->with('user', 'product.scrapType', 'product.scrapTypeColor')
            ->with('scrapType', 'scrapTypeColor', 'rating')
            ->with('quantityUnit:id,unit_name', 'payment')->get();

        $arr = [];
        $i = 1;
        foreach ($purchaseHistory as $key => $value) {
            $arr[$key]['serial_no'] = $i++;
            $arr[$key]['name'] =  $value->user->name;
            $arr[$key]['email'] =  $value->user->email;
            $arr[$key]['company_name'] =  $value->user->company_name;
            $arr[$key]['mobile_no'] =  $value->user->mobile_no;
            $arr[$key]['pan_no'] =  $value->user->pan_no;
            $arr[$key]['scrap_type'] = $value->product ? $value->product->scrapType->scrap_type_name : $value->scrapType->scrap_type_name;
            $arr[$key]['scrap_color'] = $value->product ? $value->product->scrapTypeColor->color_name : $value->scrapTypeColor->color_name;
            $arr[$key]['order_id'] = $value->id;
            $arr[$key]['quantity'] = $value->quantity ?? '';
            $arr[$key]['unit'] = $value->quantityUnit ? $value->quantityUnit->unit_name : '';
            $arr[$key]['price'] = $value->price ?? '';
            $arr[$key]['paid_amount'] = $value->paid_amount ?? '';
            $arr[$key]['remaining_amount'] = $value->remaining_amount ?? '';
            $arr[$key]['rating'] = $value->rating ? $value->rating->rating : '';
            $arr[$key]['payment_status'] = $value->payment_status == 0 ? 'Pending' : ($value->payment_status == 1 ? 'Recieved' : 'Partial');
            $arr[$key]['created_at'] = dateTimeFormat($value->created_at);
        }

        return Excel::download(new  PurchaseHistoryExport($arr), 'Purchase history.xlsx');
    }
}
