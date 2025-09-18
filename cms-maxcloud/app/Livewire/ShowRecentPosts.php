<?php

namespace App\Livewire;

use App\Models\Post;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class ShowRecentPosts extends Component
{
    public Collection $posts;

    public function mount()
    {
        // Mengambil 3 artikel terbaru berdasarkan tanggal pembuatan
        $this->posts = Post::latest()->take(3)->get();
    }

    public function render()
    {
        return view('livewire.show-recent-posts');
    }
}

