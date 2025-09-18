<?php

    namespace App\Livewire;

    use App\Models\Faq;
    use Livewire\Component;
    use Illuminate\Database\Eloquent\Collection;

    class ShowFaqs extends Component
    {
        public Collection $faqs;

        public function mount()
        {
            $this->faqs = Faq::where('is_visible', true)->orderBy('order')->get();
        }

        public function render()
        {
            return view('livewire.show-faqs');
        }
    }
    
