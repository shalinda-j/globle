<?php

namespace App\Http\Controllers;

use App\Models\HeroSection;
use App\Models\HeroSlide;
use App\Models\Service;
use App\Models\Country;
use App\Models\Testimonial;
use App\Models\Partner;
use App\Models\SiteSetting;
use App\Models\Faq;
use App\Models\Statistic;
use App\Models\CtaSection;
use App\Models\Gallery;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::first();
        $hero = HeroSection::where('is_active', true)->with(['slides' => function($query) {
            $query->where('is_active', true)->orderBy('sort_order');
        }])->first();
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();
        $countries = Country::where('is_active', true)->orderBy('sort_order')->take(8)->get();
        $testimonials = Testimonial::where('is_active', true)->orderBy('sort_order')->get();
        $partners = Partner::where('is_active', true)->orderBy('sort_order')->get();
        $faqs = Faq::with('category')->where('is_active', true)->orderBy('sort_order')->take(5)->get();
        $statistics = Statistic::where('is_active', true)->orderBy('sort_order')->get();
        $ctaSection = CtaSection::where('is_active', true)
            ->where('location', 'home')
            ->orderBy('sort_order')
            ->first() ?? CtaSection::where('is_active', true)
            ->where('location', 'default')
            ->orderBy('sort_order')
            ->first();
        $galleries = Gallery::where('is_active', true)->orderBy('sort_order')->take(8)->get();

        return view('home', compact(
            'settings',
            'hero',
            'services',
            'countries',
            'testimonials',
            'partners',
            'faqs',
            'statistics',
            'ctaSection',
            'galleries'
        ));
    }
}