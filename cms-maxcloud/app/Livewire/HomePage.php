<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('components.layouts.app')]
#[Title('MaxCloud - Cloud Hosting Cepat & Aman')]
class HomePage extends Component
{
    public function render()
    {
        return view('livewire.home-page');
    }
}
