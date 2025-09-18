<?php

namespace App\Livewire;

use App\Models\HostingPackage;
use Livewire\Component;

class ShowPackages extends Component
{
    public function render()
    {
        // Ambil semua data paket hosting dari database
        $packages = HostingPackage::all();

        // Kirim data ke view
        return view('livewire.show-packages', [
            'packages' => $packages,
        ]);
    }
}
