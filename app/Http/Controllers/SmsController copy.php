<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\PackageSale;
use App\Models\SmsMessage;
use Illuminate\Http\Request;
// use Nexmo\Laravel\Facade\Nexmo;
// use Vonage\Verify\Verification;
use Vonage\Client\Credentials\Basic;
use function PHPUnit\Framework\isNull;

use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Input;

class SmsController extends Controller
{
    public function createSingleMessage($slug){
        $packFromClientIs = PackageSale::where('slug', $slug)->orderBy('id', 'desc')->first();
        $clientDetails = Client::find($packFromClientIs->client_id);        
        // dd($clientDetails->mobile1);
        $telephone = $clientDetails->mobile1;
        return view('sms.create', compact('telephone'));
    }

    public function createSingleWhatsapp($slug){
        // dd($slug);
        $packFromClientIs = PackageSale::where('slug', $slug)->orderBy('id', 'desc')->first();
        $clientDetails = Client::find($packFromClientIs->client_id);
        $telephone = $clientDetails->mobile1;
        return view('sms.social', compact('telephone'));
    }

    // public function bulkSms(){
    //     $clients = Client::all();
    //     // $packFromClientIs = PackageSale::where('slug', $slug)->orderBy('id', 'desc')->first();
    //     // $clientDetails = Client::find($packFromClientIs->client_id);
    //     // $telephone = $clientDetails->telephone_fix_number;
    //     return view('sms.bulk', compact('clients'));
    // }

    public function bulkMessage($slug){
        // dd($slug);
        if(strlen($slug)>6){
            $oui = json_decode($slug);
            foreach(json_decode($slug) as $cible){          
                $packFromClientIs = PackageSale::where('slug', $cible)->orderBy('id', 'desc')->first();
                $clientDetails = Client::find($packFromClientIs->client_id);
                $beforeFiltre []= $clientDetails->mobile1;
                // foreach($telephone as $key=>$tel){
                //     if(isNull($tel)){
                //         array_splice($telephone, $key, 1);
                //         // unset($telephone[$key]);                    
                //     }
                // }
            }
            $telephone = array_filter($beforeFiltre);
            // dd($beforeFiltre);
            // return response()->json($slug);
            // return view('sms.bulk', compact('telephone'));
            return view('sms.message', compact('telephone'));
        }else{
            Alert::error('ERROR', 'Please Select All User First. Or Contact The System Admin And Expose The Nature Of Your Operation, THANK YOU.')->persistent(false, false);
            return redirect()->back();
        }
    }

    public function bulkSocial($slug){
        // dd(strlen($slug));
        if(strlen($slug)>6){
            $oui = json_decode($slug);
            foreach(json_decode($slug) as $cible){          
                $packFromClientIs = PackageSale::where('slug', $cible)->orderBy('id', 'desc')->first();
                $clientDetails = Client::find($packFromClientIs->client_id);
                $beforeFiltre []= $clientDetails->mobile1;
                // foreach($telephone as $key=>$tel){
                //     if(isNull($tel)){
                //         array_splice($telephone, $key, 1);
                //         // unset($telephone[$key]);                    
                //     }
                // }
            }
            $telephone = array_filter($beforeFiltre);
            // dd($beforeFiltre);
            // return response()->json($slug);
            // return view('sms.bulk', compact('telephone'));
            return view('sms.group', compact('telephone'));            
        }else{
            Alert::error('ERROR', 'Please Select All User First. Or Contact The System Admin And Expose The Nature Of Your Operation, THANK YOU.')->persistent(false, false);
            return redirect()->back();
        }
    }

    public function sendMessage(Request $request){
        //Set Time Zone as this is very important to ensure your messages are delivered on time
        date_default_timezone_set('Africa/Accra');

        // $category = request('phone_number');
        // dd($category);
        // $term = Input::get('term', false);

        //defining the parameters
        $apiKey = '43b98be85139abcd1139bec68a2761deec07'; //Remember to put your account API Key here
        $recipient = $request->phone_number; //International format (233) excluding the (+)
        $sender = 'C+ AZsatcom'; //11 Characters maximum
        $msg = $request->message;

        //encode the message
        $message = urlencode($msg);
        $sender = urlencode($sender);

        //Add Country Code To the Number
        $countryCode = '233';
        if(substr($recipient, 0, 4) == '0233'){
            $mobile = $recipient=$countryCode.''.substr($recipient, 4);
        }elseif(substr($recipient, 0, 1) == '0'){
            $mobile = $recipient=$countryCode.''.substr($recipient, 1);
        }else{
            $mobile=$recipient;
        }
        // dd($msg);
        // 233502584669

        //prepare your url
        $url = 'https://sms.textcus.com/api/send?apikey='.$apiKey.'&destination='.$mobile.'&source='.$sender.'&dlr=1&type=0'.'&message='.$message.'';

        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        // storing the text message to the database for later retrieval
        if(json_decode($response)->status==0000){
            // dd('hello world');
            // $statusSent=SmsMessage::create(['tel'=>$mobile,'message'=>$message,'status'=>1]);
            $statusSent = new SmsMessage;
            $statusSent->tel=$mobile;
            $statusSent->message=$msg;
            $statusSent->status=1;
            $statusSent->save();
            toast('The message was sent successfully.', 'success')->persistent(false, false);
            $response = json_decode($response);
            // var_dump($response);
        }else{
            // dd('error');
            $statusSent = new SmsMessage;
            $statusSent->tel=$mobile;
            $statusSent->message=$msg;
            $statusSent->status=0;
            $statusSent->save();
            toast('Message not Sent', 'error')->persistent(false, false);
            echo $err;
        }

        //response contains the response from TextCus
        // if ($err) {
        //     echo $err;
        // } else {
        //     $response = json_decode($response);
        //     var_dump($response);
        // }
        curl_close($curl);

        //NB: Remember that this is a GET request.
        $sentList = SmsMessage::orderBy('id', 'desc')->get();
        return view('sms.simple-list', compact('sentList'));
    }
    
    public function socialMessager(Request $request){
        //multiple requests
        // //defining the parameters
        // dd('$request Single');
        //in case of multiNumber [] use $toStrng=implode(',',$request->phone_number);
        // $numbRaw[] = substr($request->phone_number,0,-1);
        $numbRaw[] = $request->phone_number;
        foreach($numbRaw as $numb){
            foreach(explode(',',$numb) as $nb){
                //Add Country Code To the Number
                $countryCode = '+';
                $myNumber[] = ($countryCode.''.$nb);
            }
        }
        $recipient = $request->phone_number; //International format (233) excluding the (+)
        // $explosion=json_encode(explode(',',$recipient));
        $msg = $request->message;

        $postData = ["message"=>["text"=>$msg],
            "numbers"=> $myNumber
        ];
        // dd($postData);
        // dd(str_replace( array(",", " ",), '', $recipient));

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.whatsspot.in/api/message/text',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($postData),
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ3YWxsZXRJZCI6IjYzYzdkYWM5OTU5YzhhNTZhM2IxYzBiYiIsInVzZXJJZCI6IjYzYzdkYWM5OTU5YzhhNTZhM2IxYzBiZCIsImRldmljZUlkIjoiNjNjN2RlZDE5NTljOGE1NmEzYjFjMWEyIiwiaWF0IjoxNjc0MDQzMDg5LCJleHAiOjE2NzY1NDg2ODl9.AZad6DfyIWPEFbb0pKlri-z9snfEeyakpbpKbrbcSx0',
                'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        // dd($response);
        
        $data= json_decode($response);
        // dd($data->statusCode);    
        // storing the text message to the database for later retrieval
        foreach ($numbRaw as $unikRecipient){
            if($data->statusCode==200){
                // $statusSent=SmsMessage::create(['tel'=>$mobile,'message'=>$message,'status'=>1]);
                $statusSent = new SmsMessage;
                $statusSent->tel=$unikRecipient;
                $statusSent->message=$msg;
                $statusSent->status=1;
                $statusSent->save();
            }else{
                // dd('error');
                $statusSent = new SmsMessage;
                $statusSent->tel=$unikRecipient;
                $statusSent->message=$msg;
                $statusSent->status=0;
                $statusSent->save();
            }
        }

        //response contains the response from TextCus
        if ($err) {
            echo $err;
            toast('Message not Sent', 'error')->persistent(false, false);
        } else {
            // $response = json_decode($response);
            toast('The message was sent successfully.', 'success')->persistent(false, false);
            // var_dump($response);
        }
        curl_close($curl);

        //NB: Remember that this is a GET request.
        $sentList = SmsMessage::orderBy('id', 'desc')->get();
        return view('sms.simple-list', compact('sentList'));
    }

    public function sendWhatsAMessage(Request $request){
        // dd('$request Multiple');
        // //defining the parameters
        //in case of multiNumber ["+22996400989","+233242869492"] use $toStrng=implode(',',$request->phone_number);
        $recipient = $request->phone_number; //International format (233) excluding the (+)
        $explosion=json_encode(explode(',',$recipient));
        // $sender = 'Canal+'; //11 Characters maximum
        $msg = $request->message;

        $postData = ["message"=>["text"=>$msg],
            "numbers"=> explode(',',$recipient)
        ];

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.whatsspot.in/api/message/text',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($postData),
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ3YWxsZXRJZCI6IjYzYzdkYWM5OTU5YzhhNTZhM2IxYzBiYiIsInVzZXJJZCI6IjYzYzdkYWM5OTU5YzhhNTZhM2IxYzBiZCIsImRldmljZUlkIjoiNjNjN2RlZDE5NTljOGE1NmEzYjFjMWEyIiwiaWF0IjoxNjc0MDQzMDg5LCJleHAiOjE2NzY1NDg2ODl9.AZad6DfyIWPEFbb0pKlri-z9snfEeyakpbpKbrbcSx0',
                'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        $data= json_decode($response);

        // storing the text message to the database for later retrieval
        if($data->statusCode==200){

            $statusSent = new SmsMessage;
            $statusSent->tel=$recipient;
            $statusSent->message=$msg;
            $statusSent->status=1;
            $statusSent->save();
            toast('The message was sent successfully.', 'success')->persistent(false, false);
            $response = json_decode($response);
        }else{
            $statusSent = new SmsMessage;
            $statusSent->tel=$recipient;
            $statusSent->message=$msg;
            $statusSent->status=0;
            $statusSent->save();
            toast('Message not Sent', 'error')->persistent(false, false);
        }

        curl_close($curl);


        $sentList = SmsMessage::orderBy('id', 'desc')->get();
        return view('sms.simple-list', compact('sentList'));
    }

    public function groupSms(Request $request){
        //Set Time Zone as this is very important to ensure your messages are delivered on time
        // date_default_timezone_set('Africa/Accra');

        //defining the parameters
        $apiKey = '43b98be85139abcd1139bec68a2761deec07'; //Remember to put your account API Key here
        $recipient = $request->phone_number; //International format (233) excluding the (+)
        $sender = 'C+ AZsatcom'; //11 Characters maximum
        $msg = $request->message;

        //encode the message
        $message = urlencode($msg);
        $sender = urlencode($sender);

        $postData = urlencode($recipient);
        //prepare your url
        $url = 'https://sms.textcus.com/api/send?apikey='.$apiKey.'&destination='.$postData.'&source='.$sender.'&dlr=0&type=0'.'&message='.$message.'';

        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        
        // storing the text message to the database for later retrieval
        foreach (explode(',',$recipient) as $unikRecipient){
            if(json_decode($response)->status==0000){
                // $statusSent=SmsMessage::create(['tel'=>$mobile,'message'=>$message,'status'=>1]);
                $statusSent = new SmsMessage;
                $statusSent->tel=$unikRecipient;
                $statusSent->message=$msg;
                $statusSent->status=1;
                $statusSent->save();
            }else{
                // dd('error');
                $statusSent = new SmsMessage;
                $statusSent->tel=$unikRecipient;
                $statusSent->message=$msg;
                $statusSent->status=0;
                $statusSent->save();
            }
        }

        //response contains the response from TextCus
        if ($err) {
            echo $err;
            toast('Message not Sent', 'error')->persistent(false, false);
        } else {
            $response = json_decode($response);
            toast('The message was sent successfully.', 'success')->persistent(false, false);
            // var_dump($response);
        }
        curl_close($curl);

        //NB: Remember that this is a GET request.
        $sentList = SmsMessage::orderBy('id', 'desc')->get();
        return view('sms.simple-list', compact('sentList'));
    }

    public function sentListAction(){
        $sentList = SmsMessage::orderBy('id', 'desc')->get();
        return view('sms.simple-list', compact('sentList'));
    }

}
