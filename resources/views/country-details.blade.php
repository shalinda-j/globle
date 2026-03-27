@extends('layouts.app')

@section('title', $country->name . ' — ' . ($settings->site_name ?? 'Jayalath Global'))

@section('content')

<!-- BREADCRUMB -->
<div id="breadcrumb" class="bg-darkblue division">
    <div class="container">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb white-color">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">[ Home ]</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('countries') }}">Countries</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $country->name }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div><!-- END BREADCRUMB -->

<!-- ABOUT-9 -->
<section id="about-9" class="wide-60 about-section division">
    <div class="container">
        <div class="row">

            <!-- ABOUT TEXT -->
            <div class="col-lg-8">
                <div class="about-9-txt mb-40 pr-15">

                    <!-- Title -->
                    <h3 class="h3-md darkblue-color">Immigration to {{ $country->name }}</h3>

                    <!-- Country Flag -->
                    @if($country->flag_image)
                    <div class="country-flag-display mb-30">
                        <img class="img-fluid" src="{{ asset($country->flag_image) }}" alt="{{ $country->name }}" style="max-width: 120px;" />
                    </div>
                    @endif

                    <!-- ABOUT BOXES -->
                    <div class="a-9-boxes row bg-lightgrey d-flex align-items-center mb-40">

                        <!-- ABOUT BOX #1 -->
                        <div class="col-md-4">
                            <div class="a9-box icon-xs">
                                <div class="a9-icon grey-color"><span class="fas fa-university"></span></div>
                                <div class="a9-txt">
                                    <p class="grey-color txt-400">Universities</p>
                                    <p class="blue-color">{{ $country->visas->count() }}+ Programs</p>
                                </div>
                            </div>
                        </div>

                        <!-- ABOUT BOX #2 -->
                        <div class="col-md-4">
                            <div class="a9-box icon-xs">
                                <div class="a9-icon grey-color"><span class="fas fa-graduation-cap"></span></div>
                                <div class="a9-txt">
                                    <p class="grey-color txt-400">Students</p>
                                    <p class="blue-color">5000+</p>
                                </div>
                            </div>
                        </div>

                        <!-- ABOUT BOX #3 -->
                        <div class="col-md-4">
                            <div class="a9-box icon-xs">
                                <div class="a9-icon grey-color"><span class="fas fa-check-circle"></span></div>
                                <div class="a9-txt">
                                    <p class="grey-color txt-400">Success Rate</p>
                                    <p class="blue-color">98%</p>
                                </div>
                            </div>
                        </div>

                    </div><!-- END ABOUT BOXES -->

                    <!-- Text -->
                    <p class="grey-color">{!! nl2br(e($country->description)) !!}</p>

                    <!-- Country Visas -->
                    @if($country->visas->count() > 0)
                    <div class="country-visas mt-40">
                        <h4 class="h4-md darkblue-color">Available Visas for {{ $country->name }}</h4>
                        <div class="row">
                            @foreach($country->visas as $visa)
                            <div class="col-md-6 mb-30">
                                <div class="sbox-6">
                                    <h5 class="h5-lg darkblue-color">{{ $visa->title }}</h5>
                                    <p class="p-sm grey-color">{{ Str::limit($visa->description, 80) }}</p>
                                    <a href="{{ route('visas.show', $visa->slug) }}">Read More <i class="fas fa-caret-right"></i></a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @else
                    <div class="alert alert-info mt-30">
                        No visa information available for {{ $country->name }} at the moment. Please contact us for more details.
                    </div>
                    @endif

                    <!-- CTA -->
                    <div class="country-cta mt-40">
                        <h4 class="h4-sm darkblue-color">Ready to Start Your Journey?</h4>
                        <p class="grey-color">Contact our experts for professional assistance with immigration to {{ $country->name }}.</p>
                        <a href="{{ route('contact') }}" class="btn btn-md btn-primary tra-black-hover">
                            Get Started <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                </div>
            </div><!-- END ABOUT TEXT -->

            <!-- SIDEBAR -->
            <aside id="sidebar" class="col-lg-4">

                <!-- SIDEBAR CONTACT -->
                <div class="sidebar-div mb-50">
                    <h5 class="h5-lg">Need Assistance?</h5>
                    <p class="grey-color">Our experts can help you with immigration to {{ $country->name }}.</p>
                    @if($settings && $settings->phone)
                    <p class="grey-color"><strong>Call us:</strong> <a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->phone) }}">{{ $settings->phone }}</a></p>
                    @endif
                    <a href="{{ route('contact') }}" class="btn btn-md btn-primary black-hover mt-10">Contact Us</a>
                </div>

                <!-- SIDEBAR COUNTRIES -->
                <div class="sidebar-countries sidebar-div mb-50">
                    <h5 class="h5-lg">Other Destinations:</h5>
                    <ul class="blog-category-list clearfix">
                        @php
                            $otherCountries = \App\Models\Country::where('is_active', true)
                                ->where('id', '!=', $country->id)
                                ->orderBy('sort_order')
                                ->take(6)
                                ->get();
                        @endphp
                        @foreach($otherCountries as $otherCountry)
                        <li>
                            <a href="{{ route('countries.show', $otherCountry->slug) }}" class="txt-400">
                                <i class="fas fa-angle-double-right primary-color"></i> {{ $otherCountry->name }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

            </aside><!-- END SIDEBAR -->

        </div><!-- End row -->
    </div><!-- End container -->
</section><!-- END ABOUT-9 -->

<!-- CALL TO ACTION-4 -->
<section id="cta-4" class="bg-fixed cta-section division">
    <div class="container white-color">
        <div class="row d-flex align-items-center">

            <!-- CALL TO ACTION TEXT -->
            <div class="col-md-8 col-lg-7 offset-md-4 offset-lg-5">
                <div class="cta-txt">
                    <!-- Title -->
                    <h3 class="h3-xl">Start Your Journey to {{ $country->name }}</h3>
                    <!-- Text -->
                    <p class="p-lg">Our experienced consultants will guide you through every step of the immigration process.</p>
                    <!-- Button -->
                    <a href="{{ route('contact') }}" class="btn btn-md btn-primary tra-white-hover btn-arrow">
                        <span>Book Consultation <i class="fas fa-arrow-right"></i></span>
                    </a>
                </div>
            </div>

        </div><!-- End row -->
    </div><!-- End container -->
</section><!-- END CALL TO ACTION-4 -->

@endsection