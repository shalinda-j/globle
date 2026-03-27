<?php

namespace App\Http\Controllers;

use App\Models\CtaSection;
use App\Models\SiteSetting;
use App\Models\Country;
use App\Models\Visa;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::first();
        $countries = Country::where('is_active', true)
            ->with(['visas' => function ($query) {
                $query->where('is_active', true)->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->paginate(12);
        $ctaSection = CtaSection::where('is_active', true)
            ->where('location', 'countries')
            ->orderBy('sort_order')
            ->first() ?? CtaSection::where('is_active', true)
            ->where('location', 'default')
            ->orderBy('sort_order')
            ->first();

        return view('countries', compact('settings', 'countries', 'ctaSection'));
    }

    public function show($slug)
    {
        $settings = SiteSetting::first();
        $country = Country::where('slug', $slug)
            ->where('is_active', true)
            ->with(['visas' => function ($query) {
                $query->where('is_active', true)->orderBy('sort_order');
            }])
            ->firstOrFail();

        return view('country-details', compact('settings', 'country'));
    }
}