<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\PackageSale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use RealRashid\SweetAlert\Facades\Alert;

class AuthController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function login(Request $request){
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        // login code 
        
        if(Auth::attempt($request->only('username','password'))){
            return redirect('dashboard');
        }

        return redirect('login')->withError('Login details are not valid');

    }

    public function register_view()
    {
        return view('auth.register');
    }

    public function register(Request $request){
        // validate 
        $request->validate([
            'name'=>'required|unique:users',
            'username'=>'required|unique:users',
            'email' => 'required|unique:users|email',
            'password'=>'required|confirmed'
        ]);

        $user=new User;
        $user->name=$request->name;
        $user->role_id=2;
        $user->username=$request->username;
        $user->email=$request->email;
        $user->password=Hash::make($request->password);
        
        if(is_null(User::find($request->username))){
            $user->save();
            Alert::success('Success', 'User Ceated successfully, THANK YOU.')->persistent(false, false);
            return redirect('dashboard');
        }else{
            Alert::error('ERROR', 'Please verify Credential or Contact The System Admin And Expose The Nature Of Your Operation, THANK YOU.')->persistent(false, false);
            return redirect('register');           
        }


    }

    public function dashboard(){
        if(!is_null(PackageSale::get())){
            $subscriptionDeadLines = DB::table('package_sales')->where('alert_start_on', '<=', (Carbon::now()->add(-1, 'day'))->toDateTimeString())->orderBy('id', 'desc')->get();
            return view('dashboard');
        }else{
            return view('dashboard');
        }
    }

    public function logout(){
        Session::flush();
        Auth::logout();
        return redirect('');
    }
}
