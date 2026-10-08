<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\Cms;
use Illuminate\Http\Request;

class CmsController extends Controller
{
    public function index()
    {
        $sellerAbout = Cms::where('user_type', SELLER)->where('type', config('constants.CONTENTTYPE.ABOUTUS'))->first();
        $sellerPrivacy = Cms::where('user_type', SELLER)->where('type', config('constants.CONTENTTYPE.PRIVACYPOLICY'))->first();
        $sellerTerms = Cms::where('user_type', SELLER)->where('type', config('constants.CONTENTTYPE.TERMSCONDITION'))->first();
        $buyerAbout = Cms::where('user_type', BUYER)->where('type', config('constants.CONTENTTYPE.ABOUTUS'))->first();
        $buyerPrivacy = Cms::where('user_type', BUYER)->where('type', config('constants.CONTENTTYPE.PRIVACYPOLICY'))->first();
        $buyerTerms = Cms::where('user_type', BUYER)->where('type', config('constants.CONTENTTYPE.TERMSCONDITION'))->first();

        
        return view('admin.cms.index', [
            'sellerAbout' => $sellerAbout?$sellerAbout->content:'',
            'sellerPrivacy' => $sellerPrivacy?$sellerPrivacy->content:'',
            'sellerTerms' => $sellerTerms?$sellerTerms->content:'',
            'buyerAbout' => $buyerAbout?$buyerAbout->content:'',
            'buyerPrivacy' => $buyerPrivacy?$buyerPrivacy->content:'',
            'buyerTerms' => $buyerTerms?$buyerTerms->content:'',
        ]);
    }

    public function save(Request $request)
    {
        $content = Cms::where('user_type', $request->user_type)
            ->where('type', $request->type)->first();
        $contentType = config('constants.CONTENTTYPEVALUES')[$request->type];
        $user = $request->user_type == BUYER ? 'Buyer' : 'Seller';

        if ($content) {
            $content->update(['content' => $request->content]);
            return redirect()->back()->with(['message' => $user . ' ' . $contentType . ' updated successfully !', 'type' => 'success']);
        } else {
            $insert = [
                'user_type' => $request->user_type,
                'type' => $request->type,
                'content' => $request->content
            ];

            $res = Cms::create($insert);
            if ($res) {
                return redirect()->back()->with(['message' =>  $user . ' ' . $contentType . ' added successfully !', 'type' => 'success']);
            }
            return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
        }
    }
}
