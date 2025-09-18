<?php

    namespace App\Livewire;

    use App\Models\Testimonial;
    use Livewire\Component;
    use Illuminate\Database\Eloquent\Collection;

    class ShowTestimonials extends Component
    {
        public Collection $testimonials;

        public function mount()
        {
            $this->testimonials = Testimonial::where('is_visible', true)->get();
        }

        public function render()
        {
            return view('livewire.show-testimonials');
        }
    }
    
