@extends('layouts.app')

@section('title', $visa->title . ' — ' . ($settings->site_name ?? 'Jayalath Global'))

@section('content')

<!-- BREADCRUMB -->
<div id="breadcrumb" class="bg-darkblue division">
    <div class="container">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb white-color">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">[ Home ]</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('visas') }}">Visas</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $visa->title }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div><!-- END BREADCRUMB -->

<!-- VISA DETAILS -->
<section id="visa-details" class="wide-70 visa-details-section division">
    <div class="container">
        <div class="row">

            <!-- VISA INFO -->
            <div class="col-lg-8">
                <!-- Visa Header -->
                <div class="visa-header mb-40">
                    @if($visa->country)
                    <span class="visa-country-badge primary-color mb-10">
                        <i class="fas fa-map-marker-alt"></i> {{ $visa->country->name }}
                    </span>
                    @endif
                    <h2 class="h2-md darkblue-color">{{ $visa->title }}</h2>
                </div>

                <!-- ABOUT BOXES -->
                <div class="a-9-boxes row bg-lightgrey d-flex align-items-center mb-40">

                    <!-- BOX #1 -->
                    <div class="col-md-4">
                        <div class="a9-box icon-xs">
                            <div class="a9-icon grey-color"><span class="flaticon-358-wall-clock-1"></span></div>
                            <div class="a9-txt">
                                <p class="grey-color txt-400">Processing Time</p>
                                <p class="blue-color">{{ $visa->processing_time }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- BOX #2 -->
                    <div class="col-md-4">
                        <div class="a9-box icon-xs">
                            <div class="a9-icon grey-color"><span class="fas fa-dollar-sign"></span></div>
                            <div class="a9-txt">
                                <p class="grey-color txt-400">Visa Fee</p>
                                <p class="blue-color">${{ number_format($visa->fee, 2) }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- BOX #3 -->
                    <div class="col-md-4">
                        <div class="a9-box icon-xs">
                            <div class="a9-icon grey-color"><span class="fas fa-check-circle"></span></div>
                            <div class="a9-txt">
                                <p class="grey-color txt-400">Success Rate</p>
                                <p class="blue-color">High</p>
                            </div>
                        </div>
                    </div>

                </div><!-- END ABOUT BOXES -->

                <!-- Visa Description -->
                <div class="visa-content mb-40">
                    <h4 class="h4-sm darkblue-color">Description</h4>
                    <p class="p-lg grey-color">{!! nl2br(e($visa->description)) !!}</p>
                </div>

                <!-- Visa Requirements -->
                @if($visa->requirements)
                <div class="visa-requirements mb-40">
                    <h4 class="h4-sm darkblue-color">Requirements</h4>
                    <div class="requirements-list">
                        <p class="grey-color">{!! nl2br(e($visa->requirements)) !!}</p>
                    </div>
                </div>
                @endif

                <!-- CTA -->
                <div class="visa-cta mt-40">
                    <h4 class="h4-sm darkblue-color">Ready to Apply?</h4>
                    <p class="grey-color">Contact our experts for professional assistance with your {{ $visa->title }} application.</p>
                    <a href="{{ route('contact') }}" class="btn btn-md btn-primary tra-black-hover">
                        Get Started <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div><!-- END VISA INFO -->

            <!-- SIDEBAR -->
            <div class="col-lg-4">
                <aside class="sidebar">

                    <!-- CONTACT INFO -->
                    <div class="sidebar-widget mb-40">
                        <h5 class="h5-lg">Need Assistance?</h5>
                        <p class="grey-color">Our experts can help you with your visa application.</p>
                        @if($settings && $settings->phone)
                        <p class="grey-color"><strong>Call us:</strong> <a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->phone) }}">{{ $settings->phone }}</a></p>
                        @endif
                        <a href="{{ route('contact') }}" class="btn btn-md btn-primary black-hover mt-10">Contact Us</a>
                    </div>

                    <!-- OTHER VISAS -->
                    <div class="sidebar-widget mb-40">
                        <h5 class="h5-lg">Other Visas</h5>
                        <ul class="blog-category-list clearfix">
                            @php
                                $otherVisas = \App\Models\Visa::where('is_active', true)
                                    ->where('id', '!=', $visa->id)
                                    ->with('country')
                                    ->orderBy('sort_order')
                                    ->take(6)
                                    ->get();
                            @endphp
                            @foreach($otherVisas as $otherVisa)
                            <li>
                                <a href="{{ route('visas.show', $otherVisa->slug) }}" class="txt-400">
                                    <i class="fas fa-angle-double-right primary-color"></i>
                                    {{ $otherVisa->title }}
                                    @if($otherVisa->country)
                                        <span class="grey-color">({{ $otherVisa->country->name }})</span>
                                    @endif
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- POPULAR COUNTRIES -->
                    <div class="sidebar-countries sidebar-div mb-40">
                        <h5 class="h5-lg">Popular Countries:</h5>
                        <ul class="sidebar-country-list clearfix">
                            @php
                                $popularCountries = \App\Models\Country::where('is_active', true)
                                    ->orderBy('sort_order')
                                    ->take(3)
                                    ->get();
                            @endphp
                            @foreach($popularCountries as $country)
                            <li>
                                <a href="{{ route('countries.show', $country->slug) }}">
                                    @if($country->flag_image)
                                        <img class="img-fluid" src="{{ asset($country->flag_image) }}" alt="{{ $country->name }}" />
                                    @endif
                                    {{ $country->name }}
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>

                </aside>
            </div><!-- END SIDEBAR -->

        </div><!-- End row -->
    </div><!-- End container -->
</section><!-- END VISA DETAILS -->

<!-- CALL TO ACTION-4 -->
<section id="cta-4" class="bg-fixed cta-section division">
    <div class="container white-color">
        <div class="row d-flex align-items-center">

            <!-- CALL TO ACTION TEXT -->
            <div class="col-md-8 col-lg-7 offset-md-4 offset-lg-5">
                <div class="cta-txt">
                    <!-- Title -->
                    <h3 class="h3-xl">Get Expert Visa Assistance</h3>
                    <!-- Text -->
                    <p class="p-lg">Our experienced consultants will guide you through every step of your visa application.</p>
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