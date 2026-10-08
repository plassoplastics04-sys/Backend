<?php

namespace App\Http\Controllers\Admin\Query;

use App\Http\Controllers\Controller;
use App\Model\SellerQuery;
use App\Model\SellerQueryResponse;
use Carbon\Carbon;
use Error;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class SellerQueryController extends Controller
{
    public function index(Request $request)
    {


        if ($request->ajax()) {
            try {
                $search = $request->search;
                $sellerQuery = SellerQuery::where(function ($query) use ($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%');
                    $query->orWhere('email', 'LIKE', '%' . $search . '%');
                    $query->orWhere('mobile_no', 'LIKE', '%' . $search . '%');
                    $query->orWhere('query', 'LIKE', '%' . $search . '%');
                });
                if ($request->from_date) {
                    $sellerQuery = $sellerQuery->whereDate('created_at', '>=', Carbon::parse($request->from_date));
                }
                if ($request->to_date) {
                    $sellerQuery = $sellerQuery->whereDate('created_at', '<=', Carbon::parse($request->to_date));
                }


                $sellerQuery = $sellerQuery->with('response.responedBy')->orderBy('id', 'DESC')->paginate(ITEM_PER_PAGE);



                foreach ($sellerQuery as $key => $item) {

                    $sellerQuery[$key]->created_on = $item->created_at->format('d M Y');
                    $sellerQuery[$key]->call_opted_time = $item->call_opted_time ? dateTimeFormat($item->call_opted_time) : '';
                }

                $count = SellerQuery::count();
                return response()->json(['data' => $sellerQuery, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return res_exception($ex->getMessage());
            }
        }

        return view('admin.query.seller');
    }

    //functo to save admin response
    public function save(Request $request)
    {
        if ($request->response == '') {
            return redirect()->back()->with(['message' => trans('Please fill the textarea.'), 'type' => 'failed']);
        }
        $seller = SellerQuery::where('id', $request->query_id)->first();

        //send response email
        $to_name = 'Plasso Plastic';
        $to_email = $seller->email;
        $data = array('name' => $seller->name, 'response' => $request->response);
        Mail::mailer('smtp')->send('response-mail', $data, function ($message) use ($to_name, $to_email) {
            $message->to($to_email, $to_name)->subject('Admin Response');
            $message->from('contact@plasso.in', 'Plasso Plastic');
        });
        if (Mail::failures()) {
            // return failed mails
            return new Error(Mail::failures());
        }

        $insert = [
            'seller_query_id' => $request->query_id,
            'response' => $request->response,
            'responed_by' => Auth::user()->id
        ];
        $res = SellerQueryResponse::create($insert);
        if ($res) {
            return redirect()->back()->with(['message' => 'Response submitted successfully !', 'type' => 'success']);
        }
        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
    }
}
