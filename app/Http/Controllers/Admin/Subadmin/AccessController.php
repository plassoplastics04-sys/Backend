<?php

namespace App\Http\Controllers\Admin\Subadmin;

use App\AdminRole;
use App\Http\Controllers\Controller;
use App\Model\Access;
use App\Model\Module;
use App\Model\ModuleAccess;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccessController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {

            try {
                $search = $request->search;
                $subadmin = AdminRole::where(function ($query) use ($search) {
                    $query->where('role_name', 'LIKE', '%' . $search . '%');
                });
                if($request->role_type)
                {
                    $subadmin=$subadmin->where('id',$request->role_type);
                }
                if ($request->from_date) {
                    $subadmin = $subadmin->whereDate('created_at', '>=', Carbon::parse($request->from_date));
                }
                if ($request->to_date) {
                    $subadmin = $subadmin->whereDate('created_at', '<=', Carbon::parse($request->to_date));
                }

                $subadmin = $subadmin->with(['modules' => function ($q) {
                    $q->distinct('module_id')
                        ->with(['accesses' => function ($sq) {
                            $sq->distinct('module_id');
                        }]);
                }])->paginate(50);


                $count = AdminRole::count();
                return response()->json(['data' => $subadmin, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }
        $role = AdminRole::where('status', 1)->get();
        return view('admin.subadmin.role-list', ['role' => $role]);
    }


    public function addRole(Request $request)
    {
        $valid = $request->validate(['role_name' => 'required|string|unique:admin_roles']);

        $res = AdminRole::create($valid);
        if ($res) {
            return redirect()->back()->with(['message' => 'Role added successfully !', 'type' => 'success']);
        }
        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
    }

    public function permission()
    {
        $access = Access::get();
        $module = Module::get();
        $role = AdminRole::where('status', 1)->get();

        

        return view('admin.subadmin.role-add', ['access' => $access, 'module' => $module, 'role' => $role]);
    }



    public function addPermission(Request $request)
    {
       
        $validatedData = $request->validate([
            'role' => 'required',
            'access' => 'required',
        ]);
        $data = [];
        if (!$request->access == null) {
            DB::table('module_accesses')
                ->where('admin_role_id', $request->role)->delete();
            foreach ($request->access as $module_id => $val) {
                foreach ($val as $access_id => $item) {
                    $data[] = [
                        'admin_role_id' => $request->role,
                        'module_id' => $module_id,
                        'access_id' => $access_id,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ];
                }
            }

            $res = DB::table('module_accesses')->insert($data);

            if ($res) {
                return redirect()->route('role')->with(['message' => 'Permission added successfully !', 'type' => 'success']);
            }
            return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
        
        } else {
            DB::table('module_accesses')
                ->where('admin_role_id', $request->admin_id)->delete();
            return redirect()->route('role');
        }
    }
    public function unauthorized()
    {
        return view('admin.401');
    }
}
