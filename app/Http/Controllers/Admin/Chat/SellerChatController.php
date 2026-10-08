<?php

namespace App\Http\Controllers\Admin\Chat;

use App\ChatSeller;
use App\Http\Controllers\Controller;
use App\Model\SellerChat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerChatController extends Controller
{
    public function index(Request $request)
    {

        if ($request->ajax()) {
            $chatsData = [];
           
            if ($request->chat_type == 1) {
                $chatsData = ChatSeller::groupBy('request_id')
                                       ->with(['request', 'request.seller'])
                                       ->whereHas('request', function($q) {
                                           $q->where('request_status', '!=', 10);
                                       })
                                       ->select('request_id')
                                       ->get();
               
              

            }
            
            
            $arr = [];


            if (count($chatsData) > 0) {
                
                foreach ($chatsData as $key => $chat) {
                    // if ($chat->sellerProduct) {

                        $c = ChatSeller::select('message', 'created_at', 'request_id', 'seller_id')
                            ->where('request_id', $chat->request_id)
                            ->with('seller:id,name,image')
                            ->latest()
                            ->first();
                        $chat->message = $c->message;
                        $chat->created = dateTimeFormat($c->created_at);
                        $chat->request_id = $c->request_id;
                        $chat->seller_id = $c->seller_id;
                        $chat->name = $c->seller->name;
                        $chat->image = $c->seller->image ?? '';
                        $arr[$key] = $chat;
                    // }
                }
            }

            return response()->json(['data' => $arr]);
        }

        return view('admin.chat.seller', ['count' => 0]);
    }


    public function chatDetails(Request $request)
    {

        // return strtotime('now');
        $admin = Auth::user();
        $chatDetails = ChatSeller::select('id', 'request_id', 'message', 'created_at', 'sender_id')
            ->where('request_id', $request->request_id)
            ->with('seller:id,name,image')
            ->get();

        foreach ($chatDetails as $chat) {

            if ($chat->sender_id == $admin->chat_id) {
                $chat->isSender = 1;
                $chat->image = $admin->image ?? '';
            } else {
                $chat->isSender = 0;
                $chat->image = $chat->seller->image ?? '';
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
        $reciever = ChatSeller::where('request_id', $request->request_id)->first();
        if ($request->request_id && $request->message) {
            $chat = new  ChatSeller;
            $chat->sender_id = $admin->chat_id;
            $chat->receiver_id = $reciever->sender_id;
            $chat->admin_id = $admin->id;
            $chat->seller_id = $reciever->seller_id;
            $chat->request_id = $request->request_id;
            $chat->message = $request->message;
            $chat->save();
        }

        return true;
    }
}
