<?php

namespace App\Http\Controllers;

use App\Models\CtaSection;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Statistic;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::first();
        $services = Service::with(['country', 'visa'])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
        $statistics = Statistic::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
        $ctaSection = CtaSection::where('is_active', true)
            ->where('location', 'services')
            ->orderBy('sort_order')
            ->first() ?? CtaSection::where('is_active', true)
            ->where('location', 'default')
            ->orderBy('sort_order')
            ->first();

        return view('services', compact('settings', 'services', 'statistics', 'ctaSection'));
    }
}