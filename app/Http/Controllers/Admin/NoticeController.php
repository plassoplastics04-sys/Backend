<?php

namespace App\Http\Controllers\Admin;

use App\Admin;
use App\Http\Controllers\Controller;
use App\Model\AdminNotice;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoticeController extends Controller
{
    public function index(Request $request)
    {


        if ($request->ajax()) {
            try {
                $search = $request->search;
                $notice = AdminNotice::where(function ($query) use ($search) {
                    $query->where('notice', 'LIKE', '%' . $search . '%');
                });
                if ($request->from_date) {
                    $notice = $notice->whereDate('created_at', '>=', Carbon::parse($request->from_date));
                }
                if ($request->to_date) {
                    $notice = $notice->whereDate('created_at', '<=', Carbon::parse($request->to_date));
                }


                $notice = $notice->with('assignedTo','assignedBy')->orderBy('id', 'DESC')->paginate(ITEM_PER_PAGE);
                foreach ($notice as $notif) {
                    $notif->created_on = dateTimeFormat($notif->created_at);
                }
                $count = AdminNotice::count();
                return response()->json(['data' => $notice, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }

        $admins = Admin::where('id', '!=', Auth::user()->id)->get();
        return view('admin.notice', ['admins' => $admins]);
    }


    public function add(Request $request)
    {
        $request->validate(['notice' => 'required']);

        $assigned_by = Auth::user()->id;

        if ($request->assigned_to == 0) {
            $insert = [
                'notice' => $request->notice,
                'assigned_type' => 1,
                'assigned_by' => $assigned_by
            ];
        }
        else{
            $insert = [
                'notice' => $request->notice,
                'assigned_type' => 0,
                'assigned_by' =>$request->assigned_to,
                'assigned_by' => $assigned_by
            ];
        }

        $res=AdminNotice::create($insert);
        if ($res) {
            return redirect()->back()->with(['message' => 'Notice added successfully !', 'type' => 'success']);
        }
        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);

    }
}
