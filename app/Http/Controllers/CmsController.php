<?php

namespace App\Http\Controllers;

use App\Model\Cms;
use Illuminate\Http\Request;

class CmsController extends Controller
{
    //privacy plicy

    public function privacyPolicy()
    {
        $privacy = Cms::where('type', 2)->first()->content;
        return view('privacy-policy', compact('privacy'));
    }

    //terms condition
    public function termCondition()
    {
        $terms = Cms::where('type', 3)->first()->content;
        return view('terms-condition', compact('terms'));
    }

     //terms condition
     public function about()
     {
         $about = Cms::where('type', 1)->first()->content;
         return view('about-us', compact('about'));
     }
}
