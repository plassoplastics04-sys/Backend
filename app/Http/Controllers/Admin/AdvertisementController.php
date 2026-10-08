<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\Advertisement;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdvertisementController extends Controller
{
    public function getAdvertisement(Request $request)
    {
        if ($request->ajax()) {
            try {
                $search = $request->search;
                $adv = Advertisement::where(function ($query) use ($search) {
                    $query->where('title', 'LIKE', '%' . $search . '%');
                });
                if ($request->from_date) {
                    $adv = $adv->whereDate('start_date', '<=', Carbon::parse($request->from_date));
                }
                if ($request->to_date) {
                    $adv = $adv->whereDate('end_date', '>=', Carbon::parse($request->to_date));
                }
                if($request->user_type)
                {
                    $adv=$adv->where('user_type',$request->user_type);
                }

                $adv = $adv->orderBy('id', 'DESC')->paginate(ITEM_PER_PAGE);

                $count = Advertisement::count();
                return response()->json(['data' => $adv, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }


        return view('admin.advertise.advertisement');
    }

    public function addAdvertisement(Request $request)
    {

        $valid = $request->validate([
            'title' => 'required|max:254',
            'description' => 'required|max:254',
            'user_type' => 'required|numeric',
            'file' => 'required|mimes:png,jpg,jpeg,gif,mp4,flv,3gp| max:15360',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);
        if ($valid) {
            $valid['start_date']=sqlDateFormat($request->start_date);
            $valid['end_date']=sqlDateFormat($request->end_date);

            if ($request->hasFile('file')) {
                $file = $request->file('file');
                if (in_array($file->clientExtension(), ['png', 'jpg', 'jpeg', 'gif'])) {
                    $valid['file_type'] = IMAGE;
                } elseif (in_array($file->clientExtension(), ['mp4', 'flv', '3gp'])) {
                    $valid['file_type'] = VIDEO;
                }

                $name = time() . $file->getClientOriginalName();
                $destination_path = "advertisement";
                $path = $request->file('file')->storeAs($destination_path, $name, 'public');
                $valid['file'] = Storage::url($path);

                $res = Advertisement::create($valid);
                if ($res) {
                    return redirect()->back()->with(['message' => 'Advertisement added successfully !', 'type' => 'success']);
                }
                return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
            }
        }
    }

    public function deleteAdvertisement(Request $request)
    {
        $adv = Advertisement::where('id', $request->adv_id)->first();
        $path = url('/storage');
        $advImage = str_replace($path, '', $adv->file);

        if ($advImage) {
            Storage::delete('/public' . $advImage);
            $adv->destroy($adv->id);

            return response()->json(['message' => 'Advertisement deleted successfully !', 'status' => SUCCESS], SUCCESS);
        }
        return response()->json(['message' => trans('message.tryAgain'), 'status' => FAIL], FAIL);
    }
}
