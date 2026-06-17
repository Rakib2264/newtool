<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display blog index page
     */
    public function index()
    {
        $posts = BlogPost::with(['category', 'author'])
            ->published()
            ->latest('published_at')
            ->paginate(9);

        $categories = BlogCategory::withCount('posts')->get();
        $featuredPosts = BlogPost::with(['category', 'author'])
            ->published()
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('pages.blog.index', [
            'posts' => $posts,
            'categories' => $categories,
            'featuredPosts' => $featuredPosts,
        ]);
    }

    /**
     * Display posts by category
     */
    public function category(BlogCategory $category)
    {
        $posts = BlogPost::with(['category', 'author'])
            ->where('blog_category_id', $category->id)
            ->published()
            ->latest('published_at')
            ->paginate(9);

        $categories = BlogCategory::withCount('posts')->get();

        return view('pages.blog.category', [
            'posts' => $posts,
            'category' => $category,
            'categories' => $categories,
        ]);
    }

    /**
     * Display single blog post
     */
    public function show(BlogPost $post)
    {
        // Increment view count
        $post->increment('views');

        // Get related posts
        $relatedPosts = BlogPost::with(['category', 'author'])
            ->where('id', '!=', $post->id)
            ->where('blog_category_id', $post->blog_category_id)
            ->published()
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('pages.blog.show', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
        ]);
    }
}