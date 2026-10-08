<?php

namespace App\Http\Controllers\Admin\Subadmin;

use App\Admin;
use App\Http\Controllers\Controller;
use App\Model\HelpSupport;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SubadminController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            try {
                $search = $request->search;
               $subadmin = Admin::where(function ($query) use ($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%');
                    $query->orWhere('email', 'LIKE', '%' . $search . '%');
                });
                if ($request->from_date) {
                   $subadmin =$subadmin->whereDate('created_at', '>=', Carbon::parse($request->from_date));
                }
                if ($request->to_date) {
                   $subadmin =$subadmin->whereDate('created_at', '<=', Carbon::parse($request->to_date));
                }
                if($request->role_type)
                {
                   $subadmin=$subadmin->where('role_type',$request->role_type);
                }

               $subadmin =$subadmin->orderBy('id', 'DESC')->with('role')->paginate(ITEM_PER_PAGE);

                $count = Admin::count();
                return response()->json(['data' =>$subadmin, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }
        return view('admin.subadmin.subadmin');
    }

    public function addSubadmin(Request $request)
    {
        $valid=$request->validate([
            'name'=>'required|string',
            'email'=>'required|email|unique:admins',
            'mobile_no'=>'required|numeric|digits:10|regex:/^[6789]\d{9}$/',
            'role_type'=>'required|exists:admin_roles,id',
            'password'=>'required',
            'profile_image'=>'nullable|image|mimes:jpeg,jpg,svg'
        ]);

        if($valid)
        {
            $valid['role_id']=$request->role_type;
            $valid['password']=bcrypt($request->password);
            if ($request->file('profile_image')) {               
                $image = $request->file('profile_image');
                $name = time() . '-' . rand() . '.' . $image->getClientOriginalExtension();
                Storage::disk('public')->put($name, file_get_contents($image->getRealPath()));
                $valid['image'] = Storage::url($name);

            }
            unset($valid['role_type']);

            $res=Admin::create($valid);
            if ($res) {
                return redirect()->back()->with(['message' => 'Subadmin added successfully !', 'type' => 'success']);
            }
            return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
        
        }
    }

    public function deleteAdmin(Request $request)
    {
        $status=$request->status==ACTIVE?INACTIVE:ACTIVE;
        $res=Admin::where('id',$request->admin_id)->update(['status'=> $status]);
        if($res)
        {
            $message='Subadmin '.($status==ACTIVE?'Enabled':'Disabled').' successfully !';
            return response()->json(['message'=>$message,'status'=>SUCCESS],SUCCESS);

        }
        return response()->json(['message'=>'Something went wrong !','status'=>SUCCESS],SUCCESS);

    }
   
}
