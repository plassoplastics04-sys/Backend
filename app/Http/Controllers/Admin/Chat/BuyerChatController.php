<?php

namespace App\Http\Controllers\Admin\Chat;
use App\ChatBuyer;
use App\Http\Controllers\Controller;
use App\Model\BuyerChat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class BuyerChatController extends Controller
{
    public function index(Request $request)
    {

        if ($request->ajax()) {
            $chatsData = [];

            if ($request->chat_type == 1) {
                $chatsData = ChatBuyer::groupBy('request_id')
                    ->with(['request', 'request.user'])
                    ->whereHas('request', function ($q) {
                        $q->where('request_status', '!=', 10);
                    })
                    ->select('request_id')
                    ->get();
            }


            $arr = [];


            if (count($chatsData) > 0) {

                foreach ($chatsData as $key => $chat) {
                    // if ($chat->userProduct) {

                    $c = ChatBuyer::select('message', 'created_at', 'request_id', 'user_id')
                        ->where('request_id', $chat->request_id)
                        ->with('user:id,name,image')
                        ->latest()
                        ->first();
                    $chat->message = $c->message;
                    $chat->created = dateTimeFormat($c->created_at);
                    $chat->request_id = $c->request_id;
                    $chat->user_id = $c->user_id;
                    $chat->name = $c->user->name;
                    $chat->image = $c->user->image ?? '';
                    $arr[$key] = $chat;
                    // }
                }
            }

            return response()->json(['data' => $arr]);
        }

        return view('admin.chat.buyer', ['count' => 0]);
    }


    public function chatDetails(Request $request)
    {

        // return strtotime('now');
        $admin = Auth::user();
        $chatDetails = ChatBuyer::select('id', 'request_id', 'message', 'created_at', 'sender_id')
            ->where('request_id', $request->request_id)
            ->with('user:id,name,image')
            ->get();

        foreach ($chatDetails as $chat) {

            if ($chat->sender_id == $admin->chat_id) {
                $chat->isSender = 1;
                $chat->image = $admin->image ?? '';
            } else {
                $chat->isSender = 0;
                $chat->image = $chat->user->image ?? '';
            }
            $chat->time = timeFormat($chat->created_at);

            $chat->message_date = dateFormat($chat->created_at);
        }
        return response()->json(['data' => $chatDetails]);
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'request_id' => 'required|exists:requests,id',
            'message' => 'required|string'
        ]);

        $admin = Auth::user();
        $reciever = ChatBuyer::where('request_id', $request->request_id)->first();
        if ($request->request_id && $request->message) {
            $chat = new  ChatBuyer;
            $chat->sender_id = $admin->chat_id;
            $chat->receiver_id = $reciever->sender_id;
            $chat->admin_id = $admin->id;
            $chat->user_id = $reciever->user_id;
            $chat->request_id = $request->request_id;
            $chat->message = $request->message;
            $chat->save();
        }

        return true;
    }
}
