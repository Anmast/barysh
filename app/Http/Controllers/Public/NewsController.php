<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $posts      = Post::published()->with(['category', 'author'])->paginate(12);
        $categories = Category::ofType('news')->get();

        return view('news.index', compact('posts', 'categories'));
    }

    public function byCategory(string $categorySlug)
    {
        $category   = Category::where('slug', $categorySlug)->where('type', 'news')->firstOrFail();
        $posts      = Post::published()->where('category_id', $category->id)->with('author')->paginate(12);
        $categories = Category::ofType('news')->get();
    
        return view('news.index', compact('posts', 'category', 'categories'));
    }

    public function show(string $categorySlug, string $slug)
    {
        $post = Post::where('slug', $slug)->where('status', 'published')->with(['category', 'author'])->firstOrFail();
        $post->incrementViews();

        $related = Post::published()->where('category_id', $post->category_id)->where('id', '!=', $post->id)->limit(3)->get();

        return view('news.show', compact('post', 'related'));
    }
}
