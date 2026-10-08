<?php

namespace App\Http\Controllers\Admin;

use App\Admin;
use App\Http\Controllers\Controller;
use App\Model\Banner;
use App\Model\BannerLog;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function getBanner(Request $request)
    {
        if ($request->ajax()) {

           
            try {
                $search = $request->search;
                $banners = Banner::where(function ($query) use ($search) {
                    $query->where('title', 'LIKE', '%' . $search . '%');
                });
                if ($request->status==0) {
                    $banners = $banners->where('status', $request->status);
                }
                if ($request->status==1) {
                    $banners = $banners->where('status', $request->status);
                }
                if ($request->from_date) {
                    $banners = $banners->whereDate('start_date', '<=', Carbon::parse($request->from_date));
                }
                if ($request->to_date) {
                    $banners = $banners->whereDate('end_date', '>=', Carbon::parse($request->to_date));
                }
                if ($request->user_type) {
                    $banners = $banners->where('user_type', $request->user_type);
                }

                $banners = $banners->orderBy('id', 'DESC')->with('bannerLog.actionTakenBy')->paginate(ITEM_PER_PAGE);
                foreach ($banners as $key => $item) {

                    $admin = Admin::where('id', Auth::user()->id)->with('role')->first();
                    $banners[$key]->isAdmin = $admin->role->role_name == 'admin' ? 1 : 0;
                }
                $count = Banner::count();
                return response()->json(['data' => $banners, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }


        return view('admin.banner.banner');
    }

    public function addBanner(Request $request)
    {
        // dd($request->all());
        $valid = $request->validate([
            'title' => 'required|max:254',
            'description' => 'required|max:254',
            'reason' => 'required|max:254',
            'user_type' => 'required|numeric',
            'file' => 'required|mimes:png,jpg,jpeg,gif,mp4,flv,3gp| max:15360',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);
        if ($valid) {
            $valid['start_date'] = sqlDateFormat($request->start_date);
            $valid['end_date'] = sqlDateFormat($request->end_date);

            if ($request->hasFile('file')) {
                $file = $request->file('file');
                if (in_array($file->clientExtension(), ['png', 'jpg', 'jpeg', 'gif'])) {
                    $valid['file_type'] = IMAGE;
                } elseif (in_array($file->clientExtension(), ['mp4', 'flv', '3gp'])) {
                    $valid['file_type'] = VIDEO;
                }

                $name = time() . $file->getClientOriginalName();
                $destination_path = "banner";
                $path = $request->file('file')->storeAs($destination_path, $name, 'public');
                $valid['file'] = Storage::url($path);

                $res = Banner::create($valid)->id;
                if ($res) {
                    $insert = [
                        'banner_id' =>  $res,
                        'admin_id' => Auth::user()->id,
                        'action_type' => 3,
                        'reason' => $request->reason
                    ];
                    BannerLog::create($insert);
                    return redirect()->back()->with(['message' => 'Banner added successfully !', 'type' => 'success']);
                }
                return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
            }
        }
    }
    //change banner status of banner
    public function deleteBanner(Request $request)
    {
        //return $request->all();
        $res = Banner::where('id', $request->bannerId)->update(['status' => $request->changeStatus]);
        if ($res) {
            $insert = [
                'banner_id' =>  $request->bannerId,
                'admin_id' => Auth::user()->id,
                'action_type' => $request->changeStatus,
                'reason' => $request->reason
            ];
            BannerLog::create($insert);
            return redirect()->back()->with(['message' => 'Banner status changed successfully !', 'type' => 'success']);
        }
        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);

       
    }
}
