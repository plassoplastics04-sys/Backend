<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\HelpSupport;
use Illuminate\Http\Request;

class HelpSupportController extends Controller
{
    public function helpSupport()
    {
        $help = HelpSupport::first();
        return view('admin.subadmin.help-support', ['help' => $help]);
    }

    public function saveHelpSupport(Request $request)
    {
        $vaild = $request->validate(['mobile_no' => 'required']);
        if ($vaild) {
            if ($request->id) {
               
                $res = HelpSupport::where('id',$request->id)->update(['email'=>$request->email??'','mobile_no'=>$request->mobile_no]);
                if ($res) {
                    return redirect()->back()->with(['message' => 'Help & support no updated successfully !', 'type' => 'success']);
                }
                return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
          
            }
            $vaild['email'] = $request->email ?? '';
            $res = HelpSupport::create($vaild);
            if ($res) {
                return redirect()->back()->with(['message' => 'Help & support no added successfully !', 'type' => 'success']);
            }
            return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
        }
    }
}
