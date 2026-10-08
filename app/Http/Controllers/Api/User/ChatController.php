<?php

namespace App\Http\Controllers\Api\User;

use App\ChatBuyer;
use App\Http\Controllers\Controller;
use App\Model\BuyerChat;
use App\Model\Order;
use App\Model\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function sendMessage(Request $request)
    {
        $request->validate([
            'request_id' => 'required|exists:requests,id',
            'message' => 'required|string'
        ]);

        $buyer = Auth::user();

        if ($request->request_id && $request->message) {
            $chat = new ChatBuyer();
            $chat->sender_id = $buyer->chat_id;
            $chat->receiver_id = null;
            $chat->user_id = $buyer->id;
            $chat->request_id = $request->request_id;
            $chat->message = $request->message;
            $chat->save();
        }

        return res_success('success');
    }
    public function  chatList(Request $request)

    {

        $buyer = Auth::user();
        $search = $request->search;
        $chatLists = ChatBuyer::where('user_id', $buyer->id)
            ->whereHas('request.details.scrapType', function ($query) use ($search) {
                $query->where('scrap_type_name', 'LIKE', '%' . $search . '%');
            })
            ->with('request.details.scrapType')
            ->with('request.requestImages')
            ->select('id', 'user_id', 'request_id')
            ->orderBy('id', 'DESC')
            ->get();
        $chatData = [];

        if (count($chatLists)) {
            $arr = [];
            foreach ($chatLists->unique('request_id') as $chat) {
                $arr[] = $chat;
            }




            foreach ($arr as $key => $value) {

                $c = ChatBuyer::select('message', 'created_at', 'request_id', 'user_id')
                    ->where('request_id', $value->request_id)
                    ->latest()
                    ->first();
                $userProduct = \App\Request::where('id', $value->request_id)->first();
                $value->scrap_type = $value->request->details->scrapType->scrap_type_name;
                $value->request_image = $value->request->requestImages[0];
                $value->message = $c->message;
                $value->message_date = dateFormat($c->created_at);
                $value->isCompleted = ($userProduct->request_status == 9 || $userProduct->request_status == 9) ? 0 : 0;
                unset($value->userProduct);
                $chatData[] = $value;
            }
        }



        return response()->json([
            'status' => SUCCESS,
            'message' => 'chat list',
            'data' => $chatData
        ]);
    }

    public function chatDetail(Request $request)
    {
        $user = Auth::user();



        $chatDetails = ChatBuyer::select('id', 'request_id', 'message', 'created_at', 'sender_id')->where('user_id', $user->id)->where('request_id', $request->request_id)->get();

        foreach ($chatDetails as $chat) {

            if ($chat->sender_id == $user->chat_id) {
                $chat->isSender = 1;
            } else {
                $chat->isSender = 0;
            }
            $chat->time = timeFormat($chat->created_at);
            $chat->message_date = dateFormat($chat->created_at);
        }
        return res_success('success', $chatDetails);
    }
}
