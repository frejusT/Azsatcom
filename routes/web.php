<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/password/reset', function () {
    return view('auth.forgot_password');
})->name('forgot_password');

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->name('dashboard');
// ->middleware(['auth'])

Route::get('/', function () {
    return view('auth.login');
});




Route::group(['middleware'=>'guest'],function(){
    Route::get('login',[AuthController::class,'index'])->name('login');
    Route::post('login',[AuthController::class,'login'])->name('login')->middleware('throttle:2,1');

    // Route::get('register',[AuthController::class,'register_view'])->name('register');
    // Route::post('register',[AuthController::class,'register'])->name('register')->middleware('throttle:2,1');
});

Route::group(['middleware'=>'auth', 'middleware'=>'roleId'],function(){
    Route::get('register',[AuthController::class,'register_view'])->name('register');
    Route::post('register',[AuthController::class,'register'])->name('register')->middleware('throttle:2,1');
});


Route::group(['middleware'=>'auth'],function(){
    Route::get('dashboard',[AuthController::class,'dashboard'])->name('dashboard');
    Route::get('logout',[AuthController::class,'logout'])->name('logout');
});

Route::group(['middleware'=>'auth'],function(){
    Route::get('/brand/create', [App\Http\Controllers\AntennaBrandController::class, 'create'])->name('create.brand');
    Route::post('/brand/store', [App\Http\Controllers\AntennaBrandController::class, 'store'])->name('store.brand');
    Route::get('/brand/list', [App\Http\Controllers\AntennaBrandController::class, 'index'])->name('index.brand');

    Route::get('/category/create', [App\Http\Controllers\CategoryPackageController::class, 'create'])->name('create.category');
    Route::post('/category/store', [App\Http\Controllers\CategoryPackageController::class, 'store'])->name('store.category');
    Route::get('/category/list', [App\Http\Controllers\CategoryPackageController::class, 'index'])->name('index.category');

    Route::get('/sale/{slug}/create', [App\Http\Controllers\PackageSaleController::class, 'create'])->name('create.sale');

    Route::post('/sale/store', [App\Http\Controllers\PackageSaleController::class, 'saveSale'])->name('store.sale');
    Route::get('/sale/list', [App\Http\Controllers\PackageSaleController::class, 'index'])->name('index.sale');
    Route::get('/list/renewal', [App\Http\Controllers\PackageSaleController::class, 'renewalList'])->name('renewals');
    Route::get('/list/expired', [App\Http\Controllers\PackageSaleController::class, 'expiredList'])->name('expires');
    Route::get('/list/abonne', [App\Http\Controllers\PackageSaleController::class, 'abonneList'])->name('abonne');
    
    // Route::put('/sale/index', [App\Http\Controllers\PackageSaleController::class, 'updateDeadLine'])->name('updateDeadLine.sale');
    Route::post('/update/notif', [App\Http\Controllers\PackageSaleController::class, 'updateDeadLine'])->name('updateDeadLine-notify');

    Route::get('/create/new/{slug}', [App\Http\Controllers\SmsController::class, 'createSingleMessage'])->name('sms-create');
    Route::get('/social/{slug}', [App\Http\Controllers\SmsController::class, 'createSingleWhatsapp'])->name('whatsapp-msg');
    // Route::get('bulk/sms', [App\Http\Controllers\SmsController::class, 'bulkSms'])->name('bulk-sms');
    Route::get('/sms/sent/', [App\Http\Controllers\SmsController::class, 'sendMessage'])->name('sent-single');
    Route::post('/social/sent', [App\Http\Controllers\SmsController::class, 'sendWhatsAMessage'])->name('whatsapp-sent');
    Route::get('/group/social/{slug}', [App\Http\Controllers\SmsController::class, 'bulkSocial'])->name('bulk-social');
    Route::get('/group/sms/{slug}', [App\Http\Controllers\SmsController::class, 'bulkMessage'])->name('bulk-sms');
    Route::post('/group/social', [App\Http\Controllers\SmsController::class, 'socialMessager'])->name('social-group');
    // Route::post('/grouped/sms/sent', [App\Http\Controllers\SmsController::class, 'groupSms'])->name('sms-group');
    Route::get('/grouped/sms/sent', [App\Http\Controllers\SmsController::class, 'groupSms'])->name('sms-group');
    Route::get('/list/sms/sent', [App\Http\Controllers\SmsController::class, 'sentListAction'])->name('sms-list');//here you can get the list

    Route::get('/report', [App\Http\Controllers\PackageSaleController::class, 'report'])->name('report');
    Route::post('/search', [App\Http\Controllers\PackageSaleController::class, 'search'])->name('search');

    
    Route::get('/report/edit', [App\Http\Controllers\PackageSaleController::class, 'editableReport'])->name('update');
    Route::get('/abonner/edit/{slug}', [App\Http\Controllers\PackageSaleController::class, 'editableAbonne'])->name('update-aboner');
    Route::post('/abonner/update{slug}', [App\Http\Controllers\PackageSaleController::class, 'update'])->name('update-aboner-save');
    // 46/24
});