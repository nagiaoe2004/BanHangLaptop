<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        $posts = Post::query()
            ->where('is_published', true)
            ->latest()
            ->paginate(9);

        return view('front.news.index', compact('posts'));
    }

    public function show(Post $post): View
    {
        if (! $post->is_published) {
            abort(404);
        }

        $post->load('author');

        $latest = Post::query()
            ->where('is_published', true)
            ->where('id', '!=', $post->id)
            ->latest()
            ->limit(5)
            ->get();

        return view('front.news.show', compact('post', 'latest'));
    }
}
