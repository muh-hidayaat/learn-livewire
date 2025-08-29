<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Title;

#[Title('Home')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.index');
    }
}
