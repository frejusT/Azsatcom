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
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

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

    /**
     * Send an SMS message.
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function sendMessage(Request $request)
    {
        try {
            // Set Time Zone
            date_default_timezone_set('Africa/Accra');

            // Define parameters
            $apiKey = env('SMS_API_KEY'); // Use environment variable
            $recipient = $request->phone_number;
            $sender = 'AZSATCOM';
            $msg = $request->message;

            // Prepare data
            $data = [
                'destination' => $this->formatPhoneNumber($recipient),
                'source' => $sender,
                'dlr' => 0,
                'type' => 0,
                'message' => urlencode($msg)
            ];

            // Send request using Laravel's HTTP client
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json'
            ])->get('https://sms.textcus.com/api/v2/send', $data);

            // Handle response
            if ($response->json()['status'] == '0000') {
                SmsMessage::create(['tel' => $data['destination'], 'message' => $msg, 'status' => 1]);
                toast('The message was sent successfully.', 'success')->persistent(false, false);
            } else {
                SmsMessage::create(['tel' => $data['destination'], 'message' => $msg, 'status' => 0]);
                toast('Message not Sent', 'error')->persistent(false, false);
            }
        } catch (\Exception $e) {
            Log::error('SMS sending failed: ' . $e->getMessage());
            toast('An error occurred while sending the message.', 'error')->persistent(false, false);
        }

        // Return view with sent messages
        $sentList = SmsMessage::orderBy('id', 'desc')->get();
        return view('sms.simple-list', compact('sentList'));
    }

    /**
     * Format phone number to include country code.
     *
     * @param string $recipient
     * @return string
     */
    private function formatPhoneNumber($recipient)
    {
        $countryCode = '233';
        if (substr($recipient, 0, 4) == '0233') {
            return $countryCode . substr($recipient, 4);
        } elseif (substr($recipient, 0, 1) == '0') {
            return $countryCode . substr($recipient, 1);
        }
        return $recipient;
    }
    
    public function socialMessager(Request $request)
    {
        $numbRaw = explode(',', $request->phone_number);
        $msg = $request->message;
        $successCount = 0;
        $failCount = 0;
    
        foreach ($numbRaw as $nb) {
            $countryCode = '+';
            $toNumber = $countryCode . trim($nb);
    
            $postData = [
                "to_number" => $toNumber,
                "type" => "text",
                "message_text" => $msg
            ];

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://api.intobo.com/SendMessage/23e3d8b6ff8afa71d0f00fea993ee6b3c93c1e57/14833',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => json_encode($postData),
                CURLOPT_HTTPHEADER => array(
                    'x-api-key: edff05955afa20f6e38850fd697aa6c6bdef85fd',
                    'Content-Type: application/json'
                ),
            ));
    
            $response = curl_exec($curl);
            $err = curl_error($curl);
            curl_close($curl);
    
            $data = json_decode($response);
    
            //dd($data);
            $statusSent = new SmsMessage;
            $statusSent->tel = $toNumber;
            $statusSent->message = $msg;
    
            if ($data && isset($data->status) && $data->status == 'success') {
                $statusSent->status = 1;
                $successCount++;
            } else {
                $statusSent->status = 0;
                $failCount++;
            }
    
            $statusSent->save();
        }
    
        if ($successCount > 0 && $failCount == 0) {
            toast("Successfully sent {$successCount} message(s).", 'success')->persistent(false, false);
            $sentList = SmsMessage::orderBy('id', 'desc')->get();
            return view('sms.simple-list', compact('sentList'));
        }elseif ($successCount > 0 && $failCount > 0) {
            toast("Successfully sent {$successCount} and failed to send {$failCount} message(s).", 'warning')->persistent(false, false);
            $sentList = SmsMessage::orderBy('id', 'desc')->get();
            return view('sms.simple-list', compact('sentList'));
        }
        if ($failCount > 0 && $successCount == 0) {
            toast("Failed to send {$failCount} message(s).", 'error')->persistent(false, false);
            return \redirect()->back();
        }elseif ($successCount > 0 && $failCount > 0) {
            toast("Successfully sent {$successCount} and failed to send {$failCount} message(s).", 'warning')->persistent(false, false);
            $sentList = SmsMessage::orderBy('id', 'desc')->get();
            return view('sms.simple-list', compact('sentList'));
        }
    
        
    }

    public function sendWhatsAMessage(Request $request){
        // dd('$request Multiple');
        // //defining the parameters
        //in case of multiNumber ["+22996400989","+233242869492"] use $toStrng=implode(',',$request->phone_number);
        //$recipient = $request->phone_number; //International format (233) excluding the (+)
        //$explosion=json_encode(explode(',',$recipient));
        // $sender = 'Canal+'; //11 Characters maximum
        $recipient = explode(',', $request->phone_number);
        $msg = $request->message;

        $postData = [
            "to_number" => $request->phone_number,
            "type" => "text",
            "message_text" => $msg
        ];

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.intobo.com/SendMessage/23e3d8b6ff8afa71d0f00fea993ee6b3c93c1e57/14833',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($postData),
            CURLOPT_HTTPHEADER => array(
                'x-api-key: edff05955afa20f6e38850fd697aa6c6bdef85fd',
                'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $data= json_decode($response);

        // storing the text message to the database for later retrieval
        if($data && isset($data->status) && $data->status == 'success'){

            $statusSent = new SmsMessage;
            $statusSent->tel=$request->phone_number;
            $statusSent->message=$msg;
            $statusSent->status=1;
            //dd($recipient);
            $statusSent->save();
            toast('The message was sent successfully.', 'success')->persistent(false, false);
            //$response = json_decode($response);
            $sentList = SmsMessage::orderBy('id', 'desc')->get();
            return view('sms.simple-list', compact('sentList'));
        }else{
            $statusSent = new SmsMessage;
            $statusSent->tel=$request->phone_number;
            $statusSent->message=$msg;
            $statusSent->status=0;
            $statusSent->save();
            toast('Failed to send message.', 'error')->persistent(false, false);
            return \redirect()->back();
        }

    }

    public function groupSms(Request $request){
        //Set Time Zone as this is very important to ensure your messages are delivered on time
        // date_default_timezone_set('Africa/Accra');

        //defining the parameters
        $apiKey = 'fdfa4101fdba9618481c46722ff373c9b64c'; //Remember to put your account API Key here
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
