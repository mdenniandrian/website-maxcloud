<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('components.layouts.app')]
class BlogPost extends Component
{
    public Post $post;

    public function mount(Post $post)
    {
        // Pastikan hanya post yang sudah publish yang bisa diakses
        if (!$post->is_published) {
            abort(404);
        }
        $this->post = $post;
    }

    // Mengatur judul halaman secara dinamis
    public function getTitle(): string
    {
        return $this->post->title . ' - MaxCloud';
    }

    public function render()
    {
        return view('livewire.blog-post');
    }
}
