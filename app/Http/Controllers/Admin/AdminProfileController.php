<?php

namespace App\Http\Controllers\Admin;

use App\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminProfileController extends Controller
{
    public function index($admin_id)
    {
        $admin=Auth::user();
        return view('admin.profile',['admin'=>$admin]);

    }

    public function updatePassword(Request $request)
    {

        $data = $request->validate([

            'old_password' => 'required',
            'password' => 'required|min:8|confirmed',
            'password_confirmation' => 'required| min:8',
        ]);

        $id = Auth::user()->id;
        $user = Admin::select('password')->where('id', $id)->first();
        if (Hash::check($data['old_password'], $user->password)) {
            $res = Admin::where('id', $id)->update(['password' => bcrypt($request->password)]);
            if ($res) {
                return redirect()->back()->with(['message' => 'Password updated successfully !','type'=>'success']);
               
            }
            return redirect()->back()->with(['message' => 'Some thing went wrong !','type'=>'failed']);

        } else {
            return redirect()->back()->with(['message' => 'wrong old password!','type'=>'failed']);

        }

    }
    public function updateProfile(Request $request)
    {

        $user = Auth::user();
        $data = $request->validate([
            'name'              => 'required|string|max:254',
            'mobile_no'     =>  'required|min:10|max:14|unique:admins,mobile_no,'.$user->id,
            'profile_image'     => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            ]);

        if ($data) {
            if ($request->file('profile_image')) {
                $image = Auth::user()->image?url(Auth::user()->image):'';         
                
             
                // if ($image) {
                //     $image = explode('/', $image);

                   
                   
                //     Storage::delete($image[5]);                    
                // }
                $image = $request->file('profile_image');
                $name = time() . '-' . rand() . '.' . $image->getClientOriginalExtension();
                Storage::disk('public')->put($name, file_get_contents($image->getRealPath()));
                $data['image'] = Storage::url($name);

                if ($data['image']) {
                    $res = Admin::where('id', Auth::user()->id)->update(['image' => $data['image'],'name' => $data['name'], 'mobile_no' => $data['mobile_no']]);
                    if ($res) {
                        return redirect()->back()->with(['message' => 'Profile updated successfully !','type'=>'success']);
                    }
                }

            }
            $res = Admin::where('id', Auth::user()->id)->update(['name' => $data['name'], 'mobile_no' => $data['mobile_no']]);

            if ($res) {
                return redirect()->back()->with(['message' => 'Profile updated successfully !','type'=>'success']);
            }

        }

    }
}
