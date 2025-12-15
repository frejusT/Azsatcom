<?php

namespace App\Http\Livewire;

use App\Models\Client;
use Livewire\Component;

class Search extends Component
{
    public string $query = '';
    public $clients = [];
    public int $selectedIndex = 0;

    public function incrementIndex(){

        if($this->selectedIndex == count($this->clients)-1){
            $this->selectedIndex = 0;
            return;
        }
        $this->selectedIndex++;
    }

    public function decrementIndex(){

        if($this->selectedIndex == 0){
            $this->selectedIndex = (count($this->clients)-1);
            return;
        }
        $this->selectedIndex--;
    }

    public function updatedQuery(){
        $words = '%' . $this->query . '%';
        // dd(Job::where('title', 'like', $words)
        // ->orWhere('description', 'like', $words)
        // ->get());
        // if(strlen($this->query)>3){
            $this->clients = Client::where('name', 'like', $words)
            ->orWhere('prenom', 'like', $words)
            ->orWhere('slug', 'like', $words)
            ->get();
        // }

            // dd($this->clients);
    }

    public function resetIndex(){
        $this->reset('selectedIndex');
    }

    public function showJob(){
        // dd($this->clients[$this->selectedIndex]['id']);
        // if($this->clients->isNotEmpty()){
        //     return redirect()->route('clients.show', [$this->clients[$this->selectedIndex]['id']]);
        // }
    }

    public function render()
    {
        return view('livewire.search');
    }
}
