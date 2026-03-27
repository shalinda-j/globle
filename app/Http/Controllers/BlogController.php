<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\SiteSetting;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $settings = SiteSetting::first();
        $query = Post::where('is_active', true)
            ->where('published_at', '<=', now())
            ->with(['category', 'tags']);

        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->has('tag')) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('tags.id', $request->tag);
            });
        }

        $posts = $query->orderBy('published_at', 'desc')->paginate(9);
        $categories = Category::withCount('posts')->get();
        $tags = Tag::withCount('posts')->get();
        $latestPosts = Post::where('is_active', true)
            ->whereNotNull('published_at')
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();
        $popularCountries = Country::where('is_active', true)
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        return view('blog', compact('settings', 'posts', 'categories', 'tags', 'latestPosts', 'popularCountries'));
    }

    public function show($slug)
    {
        $settings = SiteSetting::first();
        $post = Post::where('slug', $slug)
            ->where('is_active', true)
            ->where('published_at', '<=', now())
            ->with(['category', 'tags'])
            ->firstOrFail();

        $relatedPosts = Post::where('is_active', true)
            ->where('published_at', '<=', now())
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->take(3)
            ->get();

        return view('post', compact('settings', 'post', 'relatedPosts'));
    }
}