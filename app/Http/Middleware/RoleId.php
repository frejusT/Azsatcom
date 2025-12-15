<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class RoleId
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {

        if(!Auth::check()){
            return redirect()->route('login');
        }else{
            if(Auth::user()->role_id == 1){    
                return $next($request);
            }else{                
                return redirect()->back();
                Alert::error('ERROR', 'Please Contact The System Admin And Expose The Nature Of Your Operation, THANK YOU.')->persistent(false, false);
            }
            // Auth::user()->update(['last_seen'=>Carbon::now()]);
        }
    }
}
