<?php

namespace App\Http\Controllers\Admin;

use App\AdminNotification;
use App\Http\Controllers\Controller;
use App\Model\BuyerNotification;
use App\Model\SellerNotification;
use App\Seller;
use App\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;

class AdminNotificationController extends Controller
{
    public function index(Request $request)
    {
        try {

            if ($request->ajax()) {
                try {
                    $search = $request->search;
                    $notification = AdminNotification::where(function ($query) use ($search) {
                        $query->where('title', 'LIKE', '%' . $search . '%');
                        $query->orWhere('message', 'LIKE', '%' . $search . '%');
                    });
                    if ($request->from_date) {
                        $notification = $notification->whereDate('start_date', '<=', Carbon::parse($request->from_date));
                    }
                    if ($request->to_date) {
                        $notification = $notification->whereDate('end_date', '>=', Carbon::parse($request->to_date));
                    }
                    if ($request->user_type) {
                        $notification = $notification->where('user_type', $request->user_type);
                    }

                    $notification = $notification->orderBy('id', 'DESC')->paginate(ITEM_PER_PAGE);
                    foreach ($notification as $notif) {
                        $notif->created_on = dateTimeFormat($notif->created_at);
                    }
                    $count = AdminNotification::count();
                    return response()->json(['data' => $notification, 'count' => $count], SUCCESS);
                } catch (Exception $ex) {
                    return $ex->getMessage();
                }
            }


            return view('admin.notification');
        } catch (Exception $ex) {
            return $ex->getMessage();
        }
    }


    public function sendNotification(Request $request)
    {
        $valid = $request->validate([
            'title' => 'required',
            'message' => 'required',
            'user_type' => 'required'
        ]);
        if ($valid) {
            if ($request->user_type == SELLER) {

                $sellers = Seller::select('id', 'device_token')->where('device_token', '!=', null)->get();

                if ($sellers) {
                    foreach ($sellers as $seller) {
                        sendFCM_notification($request->title, $request->message, $seller->device_token);
                        $data = [
                            "seller_id" => $seller->id,
                            "title" => $request->title,
                            "message" => $request->message
                        ];
                         SellerNotification::create($data);
                    }
                }

                $res = AdminNotification::create($valid);
                if ($res) {
                    return redirect()->back()->with(['message' => 'Notification sent successfully !', 'type' => 'success']);
                }
                return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
            }
            if ($request->user_type == BUYER) {

                $users = User::select('id', 'device_token')->where('device_token', '!=', null)->get();

                if ($users) {
                    foreach ($users as $user) {
                        sendFCM_notification($request->title, $request->message, $user->device_token);
                        $data = [
                            "user_id" => $user->id,
                            "title" => $request->title,
                            "message" => $request->message
                        ];
                        BuyerNotification::create($data);
                    }
                }

                $res = AdminNotification::create($valid);
                if ($res) {
                    return redirect()->back()->with(['message' => 'Notification sent successfully !', 'type' => 'success']);
                }
                return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
            }
        }
    }
}
