<?php

namespace App\Http\Livewire;

use App\Models\Client;
use Livewire\Component;
use App\Models\CategoryPackage;
use RealRashid\SweetAlert\Facades\Alert;

class StoreClient extends Component
{

    public $name, $prenom, $decoder_number, $mobile1, $mobile2, 
    $account_manager, $email, $address;

    public $search = '';
    public $slug;
    public $clientInfo;

    protected function rules()
    {
        return [
            'name' => 'required|string|regex:/^[a-zA-Z ]+$/',
            'prenom' => 'required|string|regex:/^[a-zA-Z ]+$/',
            //'account_manager' => 'required|string|regex:/^[a-zA-Z ]+$/',
            'decoder_number' => 'required|string|min:14|unique:clients',
            'slug' => 'required|string|min:8|unique:clients',//slug
            'mobile1' => 'required|string',
            // 'nationality' => 'required|min:6|regex:/^[a-zA-Z ]+$/',
        ];
    }

    public function updated($fields)
    {
        $this->validateOnly($fields);
    }

    public function saveClientNow(){
        $validatedData = $this->validate();

        $clients = [
            'name'=>$this->name,
            'prenom'=>$this->prenom,
            'slug'=>$this->slug,//substr( md5( time()), 1,8),//slug is now abonne number THEN I NEED TE CREATE A NEW DECODER NUMBER
            'decoder_number'=>$this->decoder_number,
            'account_manager'=>$this->account_manager,
            'mobile1'=>$this->mobile1,
            'mobile2'=>$this->mobile2,
            'email'=>$this->email,
            // 'country'=>$this->country,
            // 'city'=>$this->city,
            // 'nationality'=>$this->nationality,
            'address'=>$this->address,
        ];
        // dd($clients);
        if(Client::create($clients)){
            $this->dispatchBrowserEvent('hashchange');
            $this->resetInput();
            $this->dispatchBrowserEvent('close-modal');
            //return redirect()->route('/sale/{slug}/create');
        }else{
            $this->dispatchBrowserEvent('hasnotchange');
        }
        // Client::create($clients);
        // toast('Client added Successfully.', 'success')->persistent(false,false);
        // $this->dispatchBrowserEvent('hashchange');
        // Alert::error('ERROR', 'Please Contact The System Admin And Expose The Nature Of Your Operation, THANK YOU.')->persistent(false, false);
        // $this->resetInput();
        // $this->dispatchBrowserEvent('close-modal');
    }

    public function resetInput()
    {
        $this->name='';
        $this->prenom='';
        $this->slug='';
        $this->decoder_number='';
        $this->account_manager='';
        $this-> mobile1='';
        $this-> mobile2='';
        $this->email=''; 
        // $this->country=''; 
        // $this->city=''; 
        // $this->nationality=''; 
        $this->address='';

    }


    public function render()
    {
        $clients = Client::where('name', 'like', '%',$this->search,'%')->orderBy('id', 'DESC')->get();
        $packages = CategoryPackage::all();
        // dd($packages);
        return view('livewire.store-client', ['clients'=>$clients, 'packages'=>$packages]);
    }
}
