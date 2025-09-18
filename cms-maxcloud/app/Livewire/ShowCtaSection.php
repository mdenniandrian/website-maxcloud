<?php

    namespace App\Livewire;

    use App\Models\CtaSection;
    use Livewire\Component;

    class ShowCtaSection extends Component
    {
        public ?CtaSection $cta;

        public function mount()
        {
            $this->cta = CtaSection::where('is_active', true)->first();
        }

        public function render()
        {
            return view('livewire.show-cta-section');
        }
    }
    
