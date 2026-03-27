<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Course;
use App\Models\Post;
use App\Models\SiteSetting;
use App\Models\Visa;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $settings = SiteSetting::first();
        $query = trim($request->get('q', ''));
        $results = collect();

        if (strlen($query) >= 2) {
            $posts = Post::where('is_active', true)
                ->where('published_at', '<=', now())
                ->where(function ($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%")
                      ->orWhere('excerpt', 'like', "%{$query}%")
                      ->orWhere('content', 'like', "%{$query}%");
                })
                ->take(5)
                ->get()
                ->map(fn($p) => [
                    'type' => 'Blog',
                    'title' => $p->title,
                    'excerpt' => $p->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($p->content), 100),
                    'url' => route('blog.show', $p->slug),
                ]);

            $countries = Country::where('is_active', true)
                ->where(function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                      ->orWhere('description', 'like', "%{$query}%");
                })
                ->take(5)
                ->get()
                ->map(fn($c) => [
                    'type' => 'Country',
                    'title' => $c->name,
                    'excerpt' => \Illuminate\Support\Str::limit(strip_tags($c->description ?? ''), 100),
                    'url' => route('countries.show', $c->slug),
                ]);

            $visas = Visa::where('is_active', true)
                ->where(function ($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%")
                      ->orWhere('description', 'like', "%{$query}%");
                })
                ->take(5)
                ->get()
                ->map(fn($v) => [
                    'type' => 'Visa',
                    'title' => $v->title,
                    'excerpt' => \Illuminate\Support\Str::limit(strip_tags($v->description ?? ''), 100),
                    'url' => route('visas.show', $v->slug),
                ]);

            $courses = Course::where('is_active', true)
                ->where(function ($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%")
                      ->orWhere('description', 'like', "%{$query}%");
                })
                ->take(5)
                ->get()
                ->map(fn($c) => [
                    'type' => 'Course',
                    'title' => $c->title,
                    'excerpt' => \Illuminate\Support\Str::limit(strip_tags($c->description ?? ''), 100),
                    'url' => route('courses.show', $c->slug),
                ]);

            $results = $posts->concat($countries)->concat($visas)->concat($courses);
        }

        return view('search', compact('settings', 'query', 'results'));
    }
}
