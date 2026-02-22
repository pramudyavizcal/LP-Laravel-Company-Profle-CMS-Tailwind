<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $posts = \App\Models\Post::published()->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function show($slug)
    {
        $locale = app()->getLocale();
        $slugField = 'slug_' . $locale;

        $post = \App\Models\Post::where($slugField, $slug)
            ->where('is_published', true)
            ->firstOrFail();

        // Increment views
        $post->incrementViews();

        // Get related posts
        $relatedPosts = \App\Models\Post::published()
            ->where('id', '!=', $post->id)
            ->take(3)
            ->get();

        return view('blog.show', compact('post', 'relatedPosts'));
    }
}
