<?php

namespace App\Http\Controllers\Api\Seller;

use App\ChatSeller;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Model\SellerChat;
use App\Model\SellerProduct;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{

    // For Swagger Method For sendMessage

    /**
     * @OA\Post(
     *     path="/plasso-plastic/api/v2/seller/chat/send-message/",
     *   @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *         ),
     *     tags={"Seller"},
     *     summary="chat/send-message",
     *     description="Multiple status values can be provided with comma separated string",
     *     security={{"bearerAuth":{}}},
     
     *     operationId="sendMessage_seller",
     *            @OA\Parameter(
     *         name="request_id",
     *         in="query",
     *         description="Enter Valid Request Id for getting details of Order",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *             type="integer",
     *         )
     *     ),
     *            @OA\Parameter(
     *         name="message",
     *         in="query",
     *         description="Enter your message",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     * 
     * )
     */


    public function sendMessage(Request $request)
    {
       
        $request->validate([
            'request_id' => 'required|exists:requests,id',
            'message' => 'required|string'
        ]);

        $seller = Auth::user();
     
        if ($request->request_id && $request->message) {
            $chat = new ChatSeller();
            $chat->sender_id = $seller->chat_id;
            $chat->receiver_id = null;
            $chat->seller_id = $seller->id;
            $chat->request_id = $request->request_id;
            $chat->message = $request->message;
            $chat->save();
        }

        return res_success('success');
    }

    // For Swagger Method For chatList

    /**
     * @OA\Post(
     *     path="/plasso-plastic/api/v2/seller/chat/list/",
     *   @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *         ),
     *     tags={"Seller"},
     *     summary="chat/list",
     *     description="Multiple status values can be provided with comma separated string",
     *     security={{"bearerAuth":{}}},
     
     *     operationId="chatList_seller",
     *            @OA\Parameter(
     *         name="request_id",
     *         in="query",
     *         description="Enter Valid Request Id for getting Chat details of Order",
     *         required=false,
     *         explode=true,
     *         @OA\Schema(
     *             type="integer",
     *         )
     *     ),
     * 
     * )
     */



    public function  chatList(Request $request)
    {
        $seller = Auth::user();
        $search = $request->search;
        $chatLists = ChatSeller::where('seller_id', $seller->id)
            ->whereHas('request.details.scrapType', function ($query) use ($search) {
                $query->where('scrap_type_name', 'LIKE', '%' . $search . '%');
            })
            ->with('request.details.scrapType')
            ->with('request.requestImages')
            ->select('id', 'seller_id', 'request_id')
            ->orderBy('id', 'DESC')
            ->get();
        $chatData = [];
        
        if (count($chatLists)) {
            $arr = [];
            foreach ($chatLists->unique('request_id') as $chat) {
                $arr[] = $chat;
            }




            foreach ($arr as $key => $value) {
            
                $c = ChatSeller::select('message', 'created_at', 'request_id', 'seller_id')
                    ->where('request_id', $value->request_id)
                    ->latest()
                    ->first();
                $sellerProduct = \App\Request::where('id', $value->request_id)->first();
                $value->scrap_type = $value->request->details->scrapType->scrap_type_name;
                $value->request_image = $value->request->requestImages[0];
                $value->message = $c->message;
                $value->message_date = dateFormat($c->created_at);
                $value->isCompleted = ($sellerProduct->request_status == 9 || $sellerProduct->request_status == 9) ? 0 : 0;
                unset($value->sellerProduct);
                $chatData[]=$value;
            }
        }

       

        return response()->json([
            'status' => SUCCESS,
            'message' => 'chat list',
            'data' => $chatData
        ]);
    }

    // For Swagger Method For chatDetail

    /**
     * @OA\Post(
     *     path="/plasso-plastic/api/v2/seller/chat/details/",
     *   @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *         ),
     *     tags={"Seller"},
     *     summary="chat/details_seller",
     *     description="Multiple status values can be provided with comma separated string",
     *     security={{"bearerAuth":{}}},
     
     *     operationId="chatDetail_seller",
     *            @OA\Parameter(
     *         name="request_id",
     *         in="query",
     *         description="Enter Valid Request Id for getting Chat details of Order",
     *         required=true,
     *         explode=true,
     *         @OA\Schema(
     *             type="integer",
     *         )
     *     ),
     * 
     * )
     */



    public function chatDetail(Request $request)
    {

       
        $seller = Auth::user();


        
        $chatDetails = ChatSeller::select('id', 'request_id', 'message', 'created_at', 'sender_id')->where('seller_id', $seller->id)->where('request_id', $request->request_id)->get();

        foreach ($chatDetails as $chat) {

            if ($chat->sender_id == $seller->chat_id) {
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
