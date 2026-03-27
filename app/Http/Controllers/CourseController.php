<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Models\Course;
use App\Models\Country;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::first();
        $courses = Course::with('country')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->paginate(12);

        return view('courses', compact('settings', 'courses'));
    }

    public function show($slug)
    {
        $settings = SiteSetting::first();
        $course = Course::with('country')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
        $otherCourses = Course::with('country')
            ->where('is_active', true)
            ->where('id', '!=', $course->id)
            ->orderBy('sort_order')
            ->take(6)
            ->get();
        $popularCountries = Country::where('is_active', true)
            ->orderBy('sort_order')
            ->take(5)
            ->get();

        return view('course-details', compact('settings', 'course', 'otherCourses', 'popularCountries'));
    }
}