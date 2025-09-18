<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('components.layouts.app')]
#[Title('Blog - MaxCloud')]
class BlogIndex extends Component
{
    use WithPagination;

    public function render()
    {
        $posts = Post::where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->paginate(10);
            
        return view('livewire.blog-index', [
            'posts' => $posts,
        ]);
    }
}
