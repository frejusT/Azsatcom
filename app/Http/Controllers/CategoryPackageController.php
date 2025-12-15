<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use App\Models\AntennaBrand;
use App\Models\CategoryPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryPackageController extends Controller
{
    public function create()
    {
        if (count(AntennaBrand::get())==0) {
            return redirect()->route('create.brand');
        } else {
            $brands=AntennaBrand::get();
            return view('operation.category.create', compact('brands'));
        }
    }

    public function store(Request $request)
    {
        $rules = [
            'brand'=>'required|not_in:Choose...',
            'name'=>'required',
            'price'=>'required',
            'valideDays'=>'required',
        ];        
        $this->validate($request, $rules);

        
        $brandId=AntennaBrand::where('sku_antennas', $request->brand)->first();

        $categorySave=new CategoryPackage();
        $categorySave->name= $request->name;
        $categorySave->days_disponible= $request->valideDays;
        $categorySave->sku_packages= Str::slug($request->name).'_'.substr( md5(time().$request->name), 1,4);
        $categorySave->antenna_brand_id= $brandId->id;
        $categorySave->price= $request->price;
        $categorySave->save();
        toast('Package Added Successufully', 'success')->persistent(false, false);
        return \redirect()->route('dashboard');
    }
}
