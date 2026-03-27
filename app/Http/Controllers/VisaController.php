<?php

namespace App\Http\Controllers;

use App\Models\CtaSection;
use App\Models\SiteSetting;
use App\Models\Statistic;
use App\Models\Visa;
use App\Models\Country;
use Illuminate\Http\Request;

class VisaController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::first();
        $visas = Visa::where('is_active', true)
            ->with('country')
            ->orderBy('sort_order')
            ->paginate(12);
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        $statistics = Statistic::where('is_active', true)->orderBy('sort_order')->get();
        $ctaSection = CtaSection::where('is_active', true)
            ->where('location', 'visas')
            ->orderBy('sort_order')
            ->first() ?? CtaSection::where('is_active', true)
            ->where('location', 'default')
            ->orderBy('sort_order')
            ->first();

        return view('visas', compact('settings', 'visas', 'countries', 'statistics', 'ctaSection'));
    }

    public function show($slug)
    {
        $settings = SiteSetting::first();
        $visa = Visa::where('slug', $slug)
            ->where('is_active', true)
            ->with('country')
            ->firstOrFail();

        return view('visa-details', compact('settings', 'visa'));
    }
}