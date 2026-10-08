<?php

namespace App\Http\Middleware;

use Closure;

use Illuminate\Support\Facades\DB;

class TelescopeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $records = DB::table('telescope_entries')->select(DB::raw('*'))
            ->whereRaw('Date(created_at) < CURDATE()')->delete();
        return $next($request);
    }
}
