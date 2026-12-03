<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function index(): View
    {
        return view('welcome', [
            'posts' => Post::latest()->orderByDesc('id')->paginate(12),
        ]);
    }

    public function buttons(): View
    {
        return view('buttons');
    }

    public function show(Post $post): View
    {
        return view('posts.show', ['post' => $post]);
    }
}
