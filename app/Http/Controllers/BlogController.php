<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $posts = Post::published()
            ->with(['category', 'tags', 'user'])
            ->latest('published_at')
            ->paginate(10);
        
        $categories = Category::withCount('posts')->get();
        
        return view('blog.index', compact('posts', 'categories'));
    }

    public function show($slug)
    {
        $post = Post::published()
            ->where('slug', $slug)
            ->with(['category', 'tags', 'user'])
            ->firstOrFail();
        
        $relatedPosts = Post::published()
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->limit(3)
            ->get();
        
        return view('blog.show', compact('post', 'relatedPosts'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $posts = $category->posts()
            ->published()
            ->latest('published_at')
            ->paginate(10);
        
        return view('blog.category', compact('category', 'posts'));
    }

    public function tag($slug)
    {
        $tag = Tag::where('slug', $slug)->firstOrFail();
        $posts = $tag->posts()
            ->published()
            ->latest('published_at')
            ->paginate(10);
        
        return view('blog.tag', compact('tag', 'posts'));
    }
}