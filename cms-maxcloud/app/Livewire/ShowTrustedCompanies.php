<?php

    namespace App\Livewire;

    use App\Models\TrustedCompany;
    use Livewire\Component;
    use Illuminate\Database\Eloquent\Collection;

    class ShowTrustedCompanies extends Component
    {
        public Collection $companies;

        public function mount()
        {
            $this->companies = TrustedCompany::where('is_visible', true)->orderBy('order')->get();
        }

        public function render()
        {
            return view('livewire.show-trusted-companies');
        }
    }
    
