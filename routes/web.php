<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\VisaController;
use Illuminate\Support\Facades\Route;

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// About
Route::get('/about', [AboutController::class, 'index'])->name('about');

// Services
Route::get('/services', [ServiceController::class, 'index'])->name('services');

// Countries
Route::get('/countries', [CountryController::class, 'index'])->name('countries');
Route::get('/countries/{slug}', [CountryController::class, 'show'])->name('countries.show');

// Visas
Route::get('/visas', [VisaController::class, 'index'])->name('visas');
Route::get('/visas/{slug}', [VisaController::class, 'show'])->name('visas.show');

// Courses
Route::get('/courses', [CourseController::class, 'index'])->name('courses');
Route::get('/courses/{slug}', [CourseController::class, 'show'])->name('courses.show');

// Blog
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// Contact — rate limited to 5 submissions per minute per IP
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])
    ->middleware('throttle:5,1')
    ->name('contact.submit');

// FAQs
Route::get('/faqs', [FaqController::class, 'index'])->name('faqs');

// Partners
Route::get('/partners', [PartnerController::class, 'index'])->name('partners');

// Search
Route::get('/search', [SearchController::class, 'index'])->name('search');

// Newsletter — rate limited to 3 subscriptions per minute per IP
Route::post('/newsletter-subscribe', [NewsletterController::class, 'subscribe'])
    ->middleware('throttle:3,1')
    ->name('newsletter.subscribe');
