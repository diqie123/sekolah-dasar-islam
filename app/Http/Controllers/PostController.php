<?php

namespace App\Http\Controllers;

use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::query()
            ->whereIn('type', ['berita', 'pengumuman'])
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->paginate(9);

        return view('site.berita', compact('posts'));
    }

    public function show(Post $post)
    {
        abort_if($post->status !== 'published' || ! $post->published_at, 404);

        return view('site.berita-show', compact('post'));
    }
}
