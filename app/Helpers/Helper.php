<?php

use App\AdminRole;
use App\Model\Access;
use App\Model\BuyerNotification;
use App\Model\Module;
use App\Model\SellerNotification;
use App\Seller;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

if (!function_exists('dateFormat')) {

    function dateFormat(string $dateTime)
    {
        return date(DATE_FORMAT, strtotime($dateTime));
    }
}
if (!function_exists('simpleDate')) {

    function simpleDate(string $dateTime)
    {
        return date(SIMPLE_DATE_FORMAT, strtotime($dateTime));
    }
}

if (!function_exists('dateTimeFormat')) {

    function dateTimeFormat(string $dateTime)
    {
        return date(DATE_TIME_FORMAT, strtotime($dateTime));
    }
}

if (!function_exists('sqlDateFormat')) {

    function sqlDateFormat(string $dateTime)
    {
        return date(SQL_DATE_FORMAT, strtotime($dateTime));
    }
}
if (!function_exists('timeFormat')) {

    function timeFormat(string $dateTime)
    {
        return date(TIME_FORMAT, strtotime($dateTime));
    }
}

if (!function_exists('dateFormator')) {
    function dateFormator($date)
    {
        return date("Y-m-d", strtotime(str_replace('/', '-', $date)));
    }
}

//function to check access of loge in admin
if (!function_exists('access')) {
    function access($module, $access)
    {

        $user = Auth::user('admin');
        $role = AdminRole::where('id', $user->role_id)->first();
        if ($role->role_name == 'admin') {
            return true;
        } elseif ($role->role_name != 'admin') {
            $module = Module::where('name', $module)->first();

            $access = Access::where('name', $access)->first();
            if ($module) {
                $access = DB::table('module_accesses')
                    ->where('admin_role_id', $user->role_id)
                    ->where('module_id', $module->id)
                    ->where('access_id', $access->id)
                    ->first();

                if ($access) {
                    return true;
                }
                return false;
            }
            return false;
        }
    }
}


if (!function_exists('sendFCM_notification')) {

    function sendFCM_notification($title, $message, $ids)
    {
        $res =  [
            "to" => $ids,
            "notification" => [

                "title" => $title,
                "body" => $message,
                "icon" => "myicon",
                "sound" => "default"
            ]
        ];

        $data = json_encode($res);
        //FCM API end-point
        $url = 'https://fcm.googleapis.com/fcm/send';
        //api_key in Firebase Console -> Project Settings -> CLOUD MESSAGING -> Server key
        $server_key = 'AAAAa7j6Ug8:APA91bFHbANKeJ0N0f2xZKyMEloJwWl0PWDscosn2IrUdSFQPNeW-KvyEKXluFdcJSjdBTCE8K0a6C2oOeM5qPXLeMFdbfDHglWRCuCmqS6rnkYw3m_sqDdoyU8oPCbCXcSu3k84IUsp';
        //header with content_type api key
        $headers = array(
            'Content-Type:application/json',
            'Authorization:key=' . $server_key
        );
        //CURL request to route notification to FCM connection server (provided by Google)
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        $result = curl_exec($ch);


        if ($result === FALSE) {
            return 'Oops! FCM Send Error: ' . curl_error($ch);
        }
        curl_close($ch);
        return $result;
    }
}

if (!function_exists('sendFCM')) {

    function sendFCM($message, $user)
    {

        $title = config('app.name');
        try {

            if ($user && $user->user_type == SELLER) {
                SellerNotification::create([
                    'seller_id' => $user->id,
                    'title' => $title,
                    'message' => $message,
                ]);
            }
            if ($user && $user->user_type == BUYER) {
                BuyerNotification::create([
                    'user_id' => $user->id,
                    'title' => $title,
                    'message' => $message,
                ]);
            }

            if ($user->device_token) {
                return sendFCM_notification($title, $message, $user->device_token);
            }
            return null;
        } catch (Exception $e) {
            return res_exception($e->getMessage());
        }
    }
}

if (!function_exists('sendMail')) {

    function sendMail($email, $user_type, $name = '')
    {
        //send response email
        $to_name = 'Plasso Plastic';
        $to_email = $email;
        $name = $name;
        $data = array('name' => $name, 'user_type' => $user_type);
        Mail::mailer('smtp')->send('welcome-mail', $data, function ($message) use ($to_name, $to_email) {
            $message->to($to_email, $to_name)->subject('Welcome to the world of Plasso !!!');
            $message->from('contact@plasso.in', 'Plasso Plastic');
        });
    }
}
