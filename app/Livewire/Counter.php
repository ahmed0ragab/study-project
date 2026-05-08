<?php

namespace App\Livewire;

use Livewire\Component;

class Counter extends Component
{
    public $number = 0 ;
    public function increase(){
        $this->number += 1;
    }
    public function render()
    {
        return view('livewire.counter');
    }
}
