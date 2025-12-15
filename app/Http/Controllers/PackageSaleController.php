<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Client;
use App\Models\PackageSale;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\CategoryPackage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class PackageSaleController extends Controller
{
    public function create($slug)
    {
        $clientInfo = Client::where('slug', $slug)->first();
        $salesInfo = PackageSale::where('client_id', $clientInfo->id)->orderBy('id', 'desc')->first();
        $packages = CategoryPackage::all();
        return view('operation.sale.create', ['clientInfo' => $clientInfo, 'slug' => $slug, 'salesInfo' => $salesInfo, 'packages' => $packages]);
    }

    public function saveSale(Request $request)
    {
        $rules = [
            'category_package'=>'required|not_in:Choose...',
        ];
        $this->validate($request, $rules);

        $categoryPackageId=CategoryPackage::where('sku_packages', $request->category_package)->first();//Package Seleted by User At DAY of Sales
        
        $clientInfo = Client::where('slug', $request->decoder_number)->first();


        $salesInfo = PackageSale::where('client_id', $clientInfo->id)->orderBy('id', 'desc')->first();// Latest Package Details Bought By the User
        $salesInfoDuplicate = PackageSale::where(['client_id'=>$clientInfo->id, 'reminder_has_past'=>1])->orderBy('id', 'desc')->first();
        //TODO
        //Accumulation of subscription time and differentiation between packages at hands for same USER
        //TODO

        if(isset($salesInfoDuplicate)){
            $easySales = PackageSale::find($salesInfoDuplicate->id);

            $amountOf = $categoryPackageId->price;
            $dateEnding = (Carbon::now()->addDays($categoryPackageId->days_disponible));

            $daysToAdd = $categoryPackageId->days_disponible;
            $alertDateStart = ((Carbon::now()->addDays($daysToAdd))->add(-5, 'day'))->toDateTimeString();//this works or you can use the subscription_ends_on value instead

            $easySales->update(['reminder_sent'=>0, 'reminder_has_past'=>0, 'sum_of'=>$amountOf, 'category_package_id'=> $categoryPackageId->id, 'subscription_ends_on'=> $dateEnding, 'alert_start_on'=> $alertDateStart, 'description'=> $request->description]);
            toast('Subscription Successful, do not forget to be happy.', 'success')->persistent(false, false);
            return \redirect()->route('dashboard');
        }else{
            $amountOf = $categoryPackageId->price;
            $dateEnding = (Carbon::now()->addDays($categoryPackageId->days_disponible));
            $daysToAdd = $categoryPackageId->days_disponible;
            // dd($dateEnding);

            // Alert Start On What Time Check it's just dateEnding-5. Taken 5 randomly
            $alertDateStart = ((Carbon::now()->addDays($daysToAdd))->add(-5, 'day'))->toDateTimeString();//this works or you can use the subscription_ends_on value instead
            // dd($alertDateStart);

            $salesDetails=new PackageSale();
            $salesDetails->clientel_detail= $request->decoder_number-1;
            $salesDetails->slug= $request->decoder_number;//has guls
            $salesDetails->sum_of= $amountOf;
            $salesDetails->client_id= $clientInfo->id;
            $salesDetails->category_package_id= $categoryPackageId->id;
            // $salesDetails->time_period_suscription= $timeLaps;
            $salesDetails->subscription_ends_on= $dateEnding;
            $salesDetails->alert_start_on= $alertDateStart;//
            // $salesDetails->account= $request->account;
            $salesDetails->description= $request->description;
            // $categorySave->sku_antennas= Str::slug($request->name).'_'.today()->toDateString();//has guls
            if($salesDetails->save()){
                // Alert::success('success registration', 'Merci de votre inscription.');
                toast('Subscription Successful, do not forget to be happy.', 'success')->persistent(false, false);
                return \redirect()->route('dashboard');
            }else{
                toast('Subscription Failed.', 'error')->persistent(false, false);
                return \redirect()->back();
            }
        }

    }
    // %remind_at and %reminder_sent
    public function updateDeadLine(Request $request)
    {
        if(Auth::check()){
            if(PackageSale::where('id', $request->input('prod_id'))->exists()){
                $package_saling = PackageSale::find($request->input('prod_id'));
                $package_saling->update(['reminder_sent'=>true]);
                return response()->json(['status' => 'Sales Updated Successfully']);
            }
        }else{
            return response()->json(['status' => 'Login to Continue.']);
        }
    }

    public function renewalList()
    {
        $packageRenewals = PackageSale::where([['alert_start_on', '<', (Carbon::now()->
            add(-1, 'day'))->toDateTimeString()], ['subscription_ends_on', '>=', (Carbon::now()->
            add(-1, 'day'))->toDateTimeString()], ['reminder_has_past', '=', false]
        ])->orderBy('subscription_ends_on', 'desc')->paginate(8);

        return view('operation.sale.index', compact('packageRenewals'));
        // ->with('i', (request()->input('page', 1) - 1) * 5);
    }
    
    public function expiredList(Request $request)
    {
        /*$request->validate([
            'start_date' => 'required|date|before_or_equal:end_date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);*/

        // Fetch data
        //$auery = PackageSale::whereBetween('subscription_ends_on', [$request->start_date, $request->end_date])->get();

        /*if ($results->isEmpty()) {
            return back()->with('message', 'No data found for the specified period.')->withInput();
        }*/

        $query = PackageSale::where([['alert_start_on', '<=', (Carbon::now()->add(1, 'days'))->toDateTimeString()],
            ['subscription_ends_on', '<', (Carbon::now()->add(1, 'days'))->toDateTimeString()], ['reminder_has_past','=',1]
        ])->orderBy('subscription_ends_on', 'desc');//->paginate(100);
        //return view('operation.sale.expired', compact('packageRenewals'));


        if ($request->filled(['start_date', 'end_date'])) {
            $request->validate([
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
            ]);
    
            $from = Carbon::parse($request->start_date)->startOfDay();
            $to = Carbon::parse($request->end_date)->endOfDay();
    
            $query->whereBetween('subscription_ends_on', [$from, $to]);
        }
    
        $packageRenewals = $query->paginate(100)->appends($request->all());
    
        return view('operation.sale.expired', [
            'packageRenewals' => $packageRenewals,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);
    }

    public function abonneList()
    {
        $packageRenewals = PackageSale::where([['reminder_has_past','=',0],['subscription_ends_on', '>', (Carbon::now()->add(5, 'days'))->toDateTimeString()], 
            ['alert_start_on', '>=', (Carbon::now()->add(5, 'days'))->toDateTimeString()]
        ])->orderBy('subscription_ends_on', 'desc')->paginate(8);
        return view('operation.sale.abonne', compact('packageRenewals'));
    }

    public function report(){
        $packageRenewals = DB::table('clients')
            ->select('clients.prenom','clients.name','clients.slug','clients.mobile1','category_packages.sku_packages','package_sales.sum_of','package_sales.subscription_ends_on')
            ->join('package_sales','clients.id','=','package_sales.client_id')
            ->join('category_packages','package_sales.category_package_id','=','category_packages.id')
            ->orderBy('name', 'asc')
            ->get();
        return view('operation.report.report', compact('packageRenewals'));
    }

    public function editableReport(){
        $packageRenewals = DB::table('clients')
            ->select('clients.prenom','clients.name','clients.slug','clients.mobile1','category_packages.sku_packages','package_sales.sum_of','package_sales.subscription_ends_on')
            ->join('package_sales','clients.id','=','package_sales.client_id')
            ->join('category_packages','package_sales.category_package_id','=','category_packages.id')
            ->orderBy('name', 'asc')
            ->paginate(20);
        return view('operation.report.editable', compact('packageRenewals'));
    }

    public function search(Request $request){
        $fromDate = strtotime($request->search_from);
        $from=date('Y-m-d H:i:s', $fromDate);
        $toDate = strtotime($request->search_to);
        $to=date('Y-m-d H:i:s', $toDate);
        // $toDate   = $request->input('search_to');
        // $other    = $request->input('other');

        $packageRenewals = DB::table('clients')
            ->select('clients.prenom','clients.name','clients.slug','clients.mobile1','category_packages.sku_packages','package_sales.sum_of','package_sales.subscription_ends_on')
            ->join('package_sales','clients.id','=','package_sales.client_id')
            ->join('category_packages','package_sales.category_package_id','=','category_packages.id')
            // ->where('package_sales.subscription_ends_on','>=', $fromDate)
            ->whereBetween('package_sales.subscription_ends_on', [$from, $to])
            // ->where('package_sales.subscription_ends_on','<=', $toDate)
            // ->orderBy('subscription_ends_on', 'desc')
            ->get();

        return view('operation.report.report', compact('packageRenewals'));
    }

    public function editableAbonne($slug)
    {
        $clientInfo = Client::where('slug', $slug)->first();
        return view('operation.sale.edit', compact('clientInfo'));
    }

    public function update(Request $request, $slug)
    {
        $clientInfo = Client::where('slug', $slug)->first();
        $todo = Client::find($clientInfo->id);
        $todo->update(['name'=>$request->name, 'prenom'=>$request->prenom, 'mobile1'=>$request->mobile1, 'mobile2'=>$request->mobile2, 'home1'=>$request->mobile3]);
        toast('Subscriber Successfully Updated, do not forget to be happy.', 'success')->persistent(false, false);
        return redirect()->route('update');
    }
}