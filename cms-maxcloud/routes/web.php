<?php

use Illuminate\Support\Facades\Route;
// Import komponen Livewire
use App\Livewire\BlogIndex;
use App\Livewire\BlogPost;
use App\Livewire\HomePage; // Tambahkan ini



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', HomePage::class)->name('home');


// Ganti rute blog lama dengan yang ini
Route::get('/blog', BlogIndex::class)->name('blog.index');
Route::get('/blog/{post:slug}', BlogPost::class)->name('blog.show');
// Route::get('/{page:slug}', ShowFeatures::class)->name('features.show');


