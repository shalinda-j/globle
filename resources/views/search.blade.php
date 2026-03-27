@extends('layouts.app')

@section('title', 'Search Results' . ($query ? ' for "' . e($query) . '"' : '') . ' - ' . ($settings->site_name ?? 'Jayalath Global'))

@section('content')

<!-- BREADCRUMB -->
<div id="breadcrumb" class="bg-darkblue division">
    <div class="container">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb white-color">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">[ Home ]</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Search</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<!-- SEARCH SECTION -->
<section class="wide-70 division">
    <div class="container">

        <!-- SEARCH BAR -->
        <div class="row justify-content-center mb-60">
            <div class="col-lg-8">
                <form action="{{ route('search') }}" method="GET" class="d-flex">
                    <input type="text"
                           name="q"
                           value="{{ e($query) }}"
                           class="form-control form-control-lg mr-2"
                           placeholder="Search countries, visas, courses, blog..."
                           autofocus>
                    <button type="submit" class="btn btn-primary btn-lg px-4">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
        </div>

        @if(strlen($query) >= 2)
            <!-- RESULTS -->
            <div class="row">
                <div class="col-12">
                    <h3 class="h3-sm darkblue-color mb-30">
                        @if($results->count() > 0)
                            Found {{ $results->count() }} result{{ $results->count() !== 1 ? 's' : '' }} for
                            <span class="id-color">"{{ e($query) }}"</span>
                        @else
                            No results found for <span class="id-color">"{{ e($query) }}"</span>
                        @endif
                    </h3>
                </div>
            </div>

            @if($results->count() > 0)
                <div class="row">
                    @foreach($results as $result)
                    <div class="col-md-6 col-lg-4 mb-30">
                        <a href="{{ $result['url'] }}" class="text-decoration-none">
                            <div class="sbox-4 text-left hover-shadow" style="border:1px solid #eee; border-radius:8px; padding:24px; height:100%; transition: box-shadow 0.2s;">
                                <span class="badge badge-primary mb-10"
                                      style="background:{{ match($result['type']) {
                                          'Blog' => '#7c3aed',
                                          'Country' => '#059669',
                                          'Visa' => '#dc2626',
                                          'Course' => '#d97706',
                                          default => '#6b7280'
                                      } }}; color:#fff; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:0.5px;">
                                    {{ $result['type'] }}
                                </span>
                                <h5 class="h5-sm darkblue-color mt-10">{{ $result['title'] }}</h5>
                                @if($result['excerpt'])
                                    <p class="p-sm grey-color">{{ $result['excerpt'] }}</p>
                                @endif
                                <span class="id-color" style="font-size:13px; font-weight:600;">
                                    Explore <i class="fas fa-arrow-right ml-1"></i>
                                </span>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center py-60">
                        <i class="fas fa-search fa-3x grey-color mb-30"></i>
                        <h4 class="h4-lg darkblue-color">Nothing found</h4>
                        <p class="p-md grey-color">Try different keywords, or browse our sections below.</p>
                        <div class="mt-30">
                            <a href="{{ route('countries') }}" class="btn btn-sm btn-outline-secondary mr-10 mb-10">Countries</a>
                            <a href="{{ route('visas') }}" class="btn btn-sm btn-outline-secondary mr-10 mb-10">Visas</a>
                            <a href="{{ route('courses') }}" class="btn btn-sm btn-outline-secondary mr-10 mb-10">Courses</a>
                            <a href="{{ route('blog') }}" class="btn btn-sm btn-outline-secondary mb-10">Blog</a>
                        </div>
                    </div>
                </div>
            @endif

        @elseif(strlen($query) > 0 && strlen($query) < 2)
            <div class="row justify-content-center">
                <div class="col-lg-6 text-center py-60">
                    <p class="p-md grey-color">Please enter at least 2 characters to search.</p>
                </div>
            </div>
        @else
            <!-- Empty state -->
            <div class="row justify-content-center">
                <div class="col-lg-6 text-center py-60">
                    <i class="fas fa-compass fa-3x grey-color mb-30"></i>
                    <h4 class="h4-lg darkblue-color">What are you looking for?</h4>
                    <p class="p-md grey-color">Search across countries, visa categories, training courses, and blog posts.</p>
                </div>
            </div>
        @endif

    </div>
</section>

@endsection
