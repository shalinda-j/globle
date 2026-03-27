@extends('layouts.app')

@section('title', 'Partners & Colleges — ' . ($settings->site_name ?? 'Jayalath Global'))

@section('content')

<!-- BREADCRUMB -->
<div id="breadcrumb" class="bg-darkblue division">
    <div class="container">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb white-color">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">[ Home ]</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Our Partners & Colleges</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div><!-- END BREADCRUMB -->

<!-- BRANDS-3 -->
<section id="brands-3" class="wide-80 brands-section division">
    <div class="container">

        <!-- SECTION TITLE -->
        <div class="row">
            <div class="col-md-12 section-title center">
                <h2 class="h2-xs">Partner Institutes & Universities</h2>
                <p class="p-md">We work with leading institutions and organizations worldwide to provide the best opportunities for our clients.</p>
            </div>
        </div><!-- END SECTION TITLE -->

        @if($partners->count() > 0)
        <!-- BRANDS FILTERING BUTTONS -->
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="brands-filter mb-50">
                    <button data-filter="*" class="is-checked">All Partners</button>
                    @php
                        $partnerCountries = $partners->map(function($partner) {
                            return $partner->countryRelation ? $partner->countryRelation->name : $partner->country;
                        })->filter()->unique()->sort();
                    @endphp
                    @foreach($partnerCountries as $countryName)
                        <button data-filter=".{{ Str::slug($countryName) }}">{{ $countryName }}</button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- BRANDS HOLDER -->
        <div class="row">
            <div class="col-md-12 brands-list">
                <div class="masonry-wrap grid-loaded hover-primary">
                    @foreach($partners as $partner)
                    @php
                        $partnerCountrySlug = $partner->countryRelation ? Str::slug($partner->countryRelation->name) : ($partner->country ? Str::slug($partner->country) : '');
                    @endphp
                    <!-- BRAND -->
                    <div class="brand-3 {{ $partnerCountrySlug }}">
                        <div class="brand-logo">
                            @if($partner->logo)
                                <a href="{{ $partner->website ?? '#' }}" target="_blank" rel="noopener">
                                    <img class="img-fluid" src="{{ asset($partner->logo) }}" alt="{{ $partner->name }}" />
                                </a>
                            @endif
                            <p class="p-sm">{{ $partner->name }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div><!-- END BRANDS HOLDER -->
        @else
        <div class="row">
            <div class="col-md-12 text-center">
                <p class="grey-color">No partners to display at the moment.</p>
            </div>
        </div>
        @endif

    </div><!-- End container -->
</section><!-- END BRANDS-3 -->

<!-- ABOUT-6 -->
<section id="about-6" class="bg-scroll pt-100 about-section division">
    <div class="container white-color">
        <div class="row d-flex align-items-center">

            <!-- ABOUT IMAGE -->
            <div class="col-lg-6">
                <div class="about-6-img text-center">
                    <img class="img-fluid" src="{{ asset('images/image-08.png') }}" alt="about-image" />
                </div>
            </div>

            <!-- ABOUT TEXT -->
            <div class="col-lg-6">
                <div class="about-6-txt pc-20">

                    <!-- Title -->
                    <h2 class="h2-xs">Looking for Quality Abroad Education?</h2>

                    <!-- Text -->
                    <p class="p-md">We partner with over 350+ universities across 17 countries to help you find the perfect educational opportunity abroad.</p>

                    <!-- Small Title -->
                    <h5 class="h5-lg">350+ Universities in 17 Countries:</h5>

                    <!-- Flags list -->
                    <ul class="flags-list">
                        @foreach($featuredCountries as $country)
                        <li>
                            <a href="{{ route('countries.show', $country->slug) }}">
                                @if($country->flag_image)
                                    <img src="{{ asset($country->flag_image) }}" alt="{{ $country->name }}"/>
                                @endif
                                <span>{{ $country->name }}</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>

                </div>
            </div><!-- END ABOUT TEXT -->

        </div><!-- End row -->
    </div><!-- End container -->
</section><!-- END ABOUT-6 -->

@endsection

@push('scripts')
<script src="{{ asset('js/isotope.pkgd.min.js') }}"></script>
<script>
    $(document).ready(function() {
        // Isotope Filter
        var $grid = $('.masonry-wrap').isotope({
            itemSelector: '.brand-3',
            layoutMode: 'fitRows'
        });

        $('.brands-filter').on('click', 'button', function() {
            var filterValue = $(this).attr('data-filter');
            $grid.isotope({ filter: filterValue });
            $('.brands-filter button').removeClass('is-checked');
            $(this).addClass('is-checked');
        });
    });
</script>
@endpush