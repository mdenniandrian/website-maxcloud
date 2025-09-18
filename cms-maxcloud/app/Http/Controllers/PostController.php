<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->paginate(10);

        return view('posts.index', compact('posts'));
    }

    public function show(Post $post)
    {
        // Pastikan hanya post yang sudah publish yang bisa diakses
        if (!$post->is_published) {
            abort(404);
        }
        
        return view('posts.show', compact('post'));
    }
}
