<?php

namespace App\Http\Middleware;


use App\AdminRole;
use App\Model\Module;
use App\Model\Access;
use Closure;
use Illuminate\Support\Facades\DB;

class AdminAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next,$module, $access)
    {
        $user = $request->user('admin');
        $role=AdminRole::where('id',$user->role_id)->first();
        if ($role->role_name=='admin') {
            return $next($request);
        } elseif ($role->role_name !='admin' &&$user->status!=INACTIVE && $module && $access) {

            
            $module = Module::where('name', $module)->first();
            $access = Access::where('name', $access)->first();
            if ($module) {
                $access = DB::table('module_accesses')
                    ->where('admin_role_id', $user->role_id)
                    ->where('module_id', $module->id)
                    ->where('access_id', $access->id)
                    ->first();

                if ($access) {
                    return $next($request);
                }
                else{
                    return redirect(route('unauthorized'));
                }

        

            }
            return redirect(route('unauthorized'));
        }

        return redirect(route('unauthorized'));
    }
}
