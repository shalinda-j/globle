<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Partner;
use App\Models\TeamMember;
use App\Models\Statistic;
use App\Models\CtaSection;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::first();
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();
        $testimonials = Testimonial::with(['visa', 'country'])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
        $partners = Partner::where('is_active', true)->orderBy('sort_order')->get();
        $teamMembers = TeamMember::where('is_active', true)->orderBy('sort_order')->get();
        $statistics = Statistic::where('is_active', true)->orderBy('sort_order')->get();
        $ctaSection = CtaSection::where('is_active', true)
            ->where('location', 'about')
            ->orderBy('sort_order')
            ->first() ?? CtaSection::where('is_active', true)
            ->where('location', 'default')
            ->orderBy('sort_order')
            ->first();

        return view('about', compact('settings', 'services', 'testimonials', 'partners', 'teamMembers', 'statistics', 'ctaSection'));
    }
}