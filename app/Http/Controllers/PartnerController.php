<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Models\Partner;
use App\Models\Country;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::first();
        $partners = Partner::with('countryRelation')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
        $featuredCountries = Country::where('is_active', true)
            ->orderBy('sort_order')
            ->take(5)
            ->get();

        return view('partners', compact('settings', 'partners', 'featuredCountries'));
    }
}