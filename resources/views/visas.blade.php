@extends('layouts.app')

@section('title', 'Visa Categories — ' . ($settings->site_name ?? 'Jayalath Global'))

@section('content')

<!-- BREADCRUMB -->
<div id="breadcrumb" class="bg-darkblue division">
    <div class="container">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb white-color">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">[ Home ]</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Visa Categories</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div><!-- END BREADCRUMB -->

<!-- SERVICES-6 -->
<section id="services-6" class="wide-100 services-section division">
    <div class="container">

        <!-- SECTION TITLE -->
        <div class="row">
            <div class="col-md-12 section-title center">
                <h2 class="h2-xs">{{ $settings->site_name ?? 'Our' }} Visa Categories</h2>
                <p class="p-md">We provide expert assistance for a wide range of visa categories to help you achieve your immigration goals.</p>
            </div>
        </div>

        @if($visas->count() > 0)
        <div class="row d-flex align-items-center">
            @foreach($visas as $visa)
            <!-- SERVICE BOX -->
            <div id="sb-{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}" class="col-md-6 col-lg-4 sb-box">
                <div class="sbox-6">
                    <!-- Text -->
                    <h5 class="h5-lg darkblue-color">{{ $visa->title }}</h5>
                    <p class="p-sm grey-color">{{ Str::limit($visa->description, 80) }}</p>

                    <!--Link -->
                    <a href="{{ route('visas.show', $visa->slug) }}">Read More <i class="fas fa-caret-right"></i></a>
                </div>
            </div>
            @endforeach
        </div>

        <!-- PAGINATION -->
        <div class="row">
            <div class="col-md-12">
                <div class="pages-paginate">
                    {{ $visas->links() }}
                </div>
            </div>
        </div>
        @else
        <div class="row">
            <div class="col-md-12 text-center">
                <p class="grey-color">No visa categories available at the moment.</p>
            </div>
        </div>
        @endif

    </div><!-- End container -->
</section><!-- END SERVICES-6 -->

<!-- STATISTIC-1 -->
<div id="statistic-1" class="bg-tra-map bg-lightgrey wide-60 statistic-section division">
    <div class="container">
        @if($statistics->count() > 0)
        <div class="row">
            @foreach($statistics as $statistic)
            <!-- STATISTIC BLOCK -->
            <div class="col-sm-6 col-md-3">
                <div class="statistic-block icon-sm{{ $statistic->link ? ' statistic-clickable' : '' }}">
                    @if($statistic->link)
                        <a href="{{ $statistic->getLinkUrl() }}" class="statistic-link">
                    @endif
                        <!-- Icon -->
                        <span class="{{ $statistic->icon ?? 'flaticon-316-mortarboard' }} darkblue-color"></span>
                        <!-- Text -->
                        <h5 class="primary-color">
                            <span class="count-element">{{ $statistic->number }}</span>{{ $statistic->suffix ?? '+' }}
                        </h5>
                        <p class="grey-color">{{ $statistic->label }}</p>
                    @if($statistic->link)
                        </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="row">
            <div class="col-md-12 text-center">
                <p class="grey-color">No statistics available.</p>
            </div>
        </div>
        @endif
    </div><!-- End container -->
</div><!-- END STATISTIC-1 -->

<!-- ABOUT-5 -->
<section id="about-5" class="wide-60 about-section division">
    <div class="container">

        <!-- SECTION TITLE -->
        <div class="row">
            <div class="col-md-12 section-title">
                <h3 class="h3-lg">Find a consultant by:</h3>
                <p class="p-md">Browse our services by country or practice area to find the right consultant for your needs.</p>
            </div>
        </div>

        <div class="row">

            <!-- ABOUT TEXT -->
            <div class="col-lg-5">
                <div class="row">

                    <div class="col-sm-6">
                        <div class="about-5-txt mb-40">
                            <!-- Title -->
                            <h5 class="h5-lg">Country:</h5>
                            <!-- List -->
                            <ul class="abox-list">
                                @php
                                    $countries = \App\Models\Country::where('is_active', true)
                                        ->orderBy('sort_order')
                                        ->take(6)
                                        ->get();
                                @endphp
                                @foreach($countries as $country)
                                <li><a href="{{ route('countries.show', $country->slug) }}">{{ $country->name }}</a></li>
                                @endforeach
                                <li class="more-info-link darkblue-color">
                                    <a href="{{ route('countries') }}">View All <i class="fas fa-caret-right"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="about-5-txt mb-40">
                            <!-- Title -->
                            <h5 class="h5-lg">Practice Area:</h5>
                            <!-- List -->
                            <ul class="abox-list">
                                @php
                                    $practiceVisas = \App\Models\Visa::where('is_active', true)
                                        ->orderBy('sort_order')
                                        ->take(6)
                                        ->get();
                                @endphp
                                @foreach($practiceVisas as $visa)
                                <li><a href="{{ route('visas.show', $visa->slug) }}">{{ $visa->title }}</a></li>
                                @endforeach
                                <li class="more-info-link darkblue-color">
                                    <a href="{{ route('visas') }}">View All <i class="fas fa-caret-right"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div><!-- END ABOUT TEXT -->

            <!-- ABOUT IMAGE -->
            <div class="col-lg-7">
                <div class="about-5-img text-center mb-40">
                    <img class="img-fluid" src="{{ asset('images/world-map.png') }}" alt="world-map" />
                </div>
            </div>

        </div><!-- End row -->
    </div><!-- End container -->
</section><!-- END ABOUT-5 -->

<!-- CALL TO ACTION-4 -->
@section('cta_styles')
@if($ctaSection && $ctaSection->background_image)
<style>
    #cta-4 {
        background-image: url('{{ asset($ctaSection->background_image) }}') !important;
    }
</style>
@endif
@endsection
<section id="cta-4" class="bg-fixed cta-section division">
    <div class="container white-color">
        <div class="row d-flex align-items-center">

            <!-- CALL TO ACTION TEXT -->
            <div class="col-md-8 col-lg-7 offset-md-4 offset-lg-5">
                <div class="cta-txt">
                    @if($ctaSection)
                        <!-- Title -->
                        <h3 class="h3-xl">{{ $ctaSection->title }}</h3>
                        <!-- Text -->
                        <p class="p-lg">{{ $ctaSection->description }}</p>
                        <!-- Button -->
                        <a href="{{ $ctaSection->button_link ?? route('contact') }}" class="btn btn-md btn-primary tra-white-hover btn-arrow">
                            <span>{{ $ctaSection->button_text ?? 'Get Consultation' }} <i class="fas fa-arrow-right"></i></span>
                        </a>
                    @else
                        <!-- Title -->
                        <h3 class="h3-xl">Consultations for prospective immigrants</h3>
                        <!-- Text -->
                        <p class="p-lg">Get expert guidance on your immigration journey from our experienced consultants.</p>
                        <!-- Button -->
                        <a href="{{ route('contact') }}" class="btn btn-md btn-primary tra-white-hover btn-arrow">
                            <span>Get Consultation <i class="fas fa-arrow-right"></i></span>
                        </a>
                    @endif
                </div>
            </div>

        </div><!-- End row -->
    </div><!-- End container -->
</section><!-- END CALL TO ACTION-4 -->

@endsection

@push('styles')
<style>
/* Clickable Statistics */
.statistic-clickable {
    cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.statistic-clickable:hover {
    transform: translateY(-5px);
}
.statistic-link {
    text-decoration: none;
    color: inherit;
    display: block;
}
.statistic-link:hover {
    text-decoration: none;
}
</style>
@endpush