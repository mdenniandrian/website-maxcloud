<?php

namespace App\Livewire;

use App\Models\Feature;
use Livewire\Component;
use Illuminate\Database\Eloquent\Collection;

class ShowFeatures extends Component
{
    public Collection $features;

    public function mount()
    {
        $this->features = Feature::where('is_visible', true)->orderBy('order')->get();
    }

    public function render()
    {
        return view('livewire.show-features');
    }
}


