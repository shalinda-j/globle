<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Models\Faq;
use App\Models\FaqCategory;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::first();
        $categories = FaqCategory::with(['faqs' => function ($query) {
            $query->where('is_active', true)->orderBy('sort_order');
        }])->orderBy('sort_order')->get();

        return view('faqs', compact('settings', 'categories'));
    }
}