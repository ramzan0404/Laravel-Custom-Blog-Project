<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;

class WebsiteController extends Controller
{
    public function home()
    {
        // Main posts
        $posts = Post::with(['gallery', 'category'])
            ->where('is_published', Post::Published)
            ->latest()
            ->simplePaginate(1);

        // Latest 5 posts for sidebar
        $latestPosts = Post::with('gallery')
            ->where('is_published', Post::Published)
            ->latest()
            ->take(5)
            ->get();

        // Categories
        $categories = Category::latest()->get();

        return view('website.blog.index', compact(
            'posts',
            'latestPosts',
            'categories'
        ));
    }

    public function show(Post $post)
    {
        return view('website.blog.single', ['post' => $post]);
    }
}