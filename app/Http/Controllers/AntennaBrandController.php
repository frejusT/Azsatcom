<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use App\Models\AntennaBrand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AntennaBrandController extends Controller
{
    public function create(){
        if(!Auth::user()->role_id){
            return view('auth/login');
        }else{
            return view('operation.brand.create');
        }
    }

    public function store(Request $request){
        $rules = [
            'name'=>'required',
        ];        
        $this->validate($request, $rules);

        $brandSave=new AntennaBrand();
        $brandSave->name= $request->name;
        $brandSave->sku_antennas= Str::slug($request->name).'_'.substr( md5(time().$request->name), 1,4);
        $brandSave->save();
        toast('Antenna Added Successufully', 'success')->persistent(false, false);

        return \redirect()->route('dashboard');
    }
}
