<?php

    namespace App\Livewire;

    use App\Models\HeroSection;
    use Livewire\Component;

    class ShowHeroSection extends Component
    {
        public $hero;

        public function mount()
        {
            // Ambil satu-satunya hero section yang aktif
            $this->hero = HeroSection::where('is_active', true)->first();
        }

        public function render()
        {
            return view('livewire.show-hero-section');
        }
    }
    
