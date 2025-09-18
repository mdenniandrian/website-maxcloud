<?php

namespace App\Livewire;

use Livewire\Component;

class AnimatedSection extends Component
{
    public $animationType = 'fadeInUp';
    public $delay = 0;
    public $stagger = false;
    public $children = [];

    public function mount($animationType = 'fadeInUp', $delay = 0, $stagger = false)
    {
        $this->animationType = $animationType;
        $this->delay = $delay;
        $this->stagger = $stagger;
    }

    public function render()
    {
        return view('livewire.animated-section');
    }
}

