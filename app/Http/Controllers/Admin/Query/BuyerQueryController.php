<?php

namespace App\Http\Controllers\Admin\Query;

use App\Http\Controllers\Controller;
use App\Model\BuyerQuery;
use App\Model\BuyerQueryResponse;
use Carbon\Carbon;
use Error;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class BuyerQueryController extends Controller
{
    public function index(Request $request)
    {

        if ($request->ajax()) {
            try {
                $search = $request->search;
                $buyerQuery = BuyerQuery::where(function ($query) use ($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%');
                    $query->orWhere('email', 'LIKE', '%' . $search . '%');
                    $query->orWhere('mobile_no', 'LIKE', '%' . $search . '%');
                    $query->orWhere('query', 'LIKE', '%' . $search . '%');
                });
                if ($request->from_date) {
                    $buyerQuery = $buyerQuery->whereDate('created_at', '>=', Carbon::parse($request->from_date));
                }
                if ($request->to_date) {
                    $buyerQuery = $buyerQuery->whereDate('created_at', '<=', Carbon::parse($request->to_date));
                }


                $buyerQuery = $buyerQuery->orderBy('id', 'DESC')->with('response.responedBy')->paginate(ITEM_PER_PAGE);



                foreach ($buyerQuery as $key => $item) {

                    $buyerQuery[$key]->created_on = $item->created_at->format('d M Y');
                    $buyerQuery[$key]->call_opted_time = $item->call_opted_time ? dateTimeFormat($item->call_opted_time) : '';
                }

                $count = BuyerQuery::count();
                return response()->json(['data' => $buyerQuery, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return res_exception($ex->getMessage());
            }
        }

        return view('admin.query.buyer');
    }



    //functo to save admin response
    public function save(Request $request)
    {
        if ($request->response == '') {
            return redirect()->back()->with(['message' => trans('Please fill the textarea.'), 'type' => 'failed']);
        }
        $buyer = BuyerQuery::where('id', $request->query_id)->first();

        //send response email
        $to_name = 'Plasso Plastic';
        $to_email = $buyer->email;
        $data = array('name' => $buyer->name, 'response' => $request->response);
        Mail::mailer('smtp')->send('response-mail', $data, function ($message) use ($to_name, $to_email) {
            $message->to($to_email, $to_name)->subject('Admin Response');
            $message->from('contact@plasso.in', 'Plasso Plastic');
        });
        if (Mail::failures()) {
            // return failed mails
            return new Error(Mail::failures());
        }
        $insert = [
            'buyer_query_id' => $request->query_id,
            'response' => $request->response,
            'responed_by' => Auth::user()->id
        ];
        $res = BuyerQueryResponse::create($insert);
        if ($res) {
            return redirect()->back()->with(['message' => 'Response submitted successfully !', 'type' => 'success']);
        }
        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
    }
}
