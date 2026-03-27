@extends('layouts.app')

@section('title', 'Services — ' . ($settings->site_name ?? 'Jayalath Global'))

@section('content')

<!-- BREADCRUMB -->
<div id="breadcrumb" class="bg-darkblue division">
    <div class="container">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb white-color">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">[ Home ]</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Services</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div><!-- END BREADCRUMB -->

<!-- SERVICES-4 -->
<section id="services-4" class="wide-100 services-section division">
    <div class="container">

        <!-- SECTION TITLE -->
        <div class="row">
            <div class="col-md-12 section-title center">
                <h2 class="h2-xs">Our Immigration Services</h2>
                <p class="p-md">We provide comprehensive immigration services to help you achieve your dreams of living, working, or studying abroad.</p>
            </div>
        </div><!-- END SECTION TITLE -->

        @if($services->count() > 0)
        <div class="row">
            @foreach($services as $service)
            <!-- SERVICE BOX -->
            <div class="col-md-6 col-lg-4">
                <div class="sbox-4 icon-sm">
                    <a href="{{ $service->link && !str_starts_with($service->link, 'http') ? url($service->link) : ($service->link ?: route('home') . '#services') }}">
                        <!-- Icon -->
                        <div class="sbox-4-icon primary-color">
                            <span class="{{ $service->icon ?? 'flaticon-431-bank' }}"></span>
                        </div>

                        <!-- Text -->
                        <div class="sbox-4-txt">
                            <h5 class="h5-md darkblue-color">
                                {{ $service->title }}
                                @if($service->country || $service->visa)
                                    <span class="service-badges">
                                        @if($service->country)
                                            <span class="badge badge-sm badge-primary ml-1">{{ $service->country->name }}</span>
                                        @endif
                                        @if($service->visa)
                                            <span class="badge badge-sm badge-secondary ml-1">{{ $service->visa->title }}</span>
                                        @endif
                                    </span>
                                @endif
                            </h5>
                            <p class="grey-color">{{ $service->description }}</p>
                        </div>
                    </a>
                </div>
            </div>
            @endforeach
        </div><!-- End row -->
        @else
        <div class="row">
            <div class="col-md-12 text-center">
                <p class="grey-color">No services available at the moment.</p>
            </div>
        </div>
        @endif

    </div><!-- End container -->
</section><!-- END SERVICES-4 -->

<!-- STATISTIC-1 -->
<div id="statistic-1" class="bg-tra-map bg-lightgrey wide-60 statistic-section division">
    <div class="container">
        @if($statistics->count() > 0)
        <div class="row">
            @foreach($statistics as $statistic)
            <!-- STATISTIC BLOCK -->
            <div class="col-sm-6 col-md-3">
                <div class="statistic-block icon-sm @if($statistic->link) clickable-statistic @endif">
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

<!-- CALL TO ACTION-4 -->
<section id="cta-4" class="bg-fixed cta-section division" @if($ctaSection && $ctaSection->background_image) style="background-image: url('{{ asset('storage/' . $ctaSection->background_image) }}');" @endif>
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
                            <span>{{ $ctaSection->button_text ?? 'Contact Us' }} <i class="fas fa-arrow-right"></i></span>
                        </a>
                    @else
                        <!-- Title -->
                        <h3 class="h3-xl">Ready to Start Your Journey?</h3>
                        <!-- Text -->
                        <p class="p-lg">Contact us today for a free consultation and take the first step towards your immigration goals.</p>
                        <!-- Button -->
                        <a href="{{ route('contact') }}" class="btn btn-md btn-primary tra-white-hover btn-arrow">
                            <span>Contact Us <i class="fas fa-arrow-right"></i></span>
                        </a>
                    @endif
                </div>
            </div>

        </div><!-- End row -->
    </div><!-- End container -->
</section><!-- END CALL TO ACTION-4 -->

@endsection

@section('styles')
<style>
    /* Service Badges */
    .service-badges .badge {
        font-size: 10px;
        font-weight: 500;
        padding: 3px 8px;
        border-radius: 3px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .service-badges .badge-primary {
        background-color: #2c3e50;
    }
    .service-badges .badge-secondary {
        background-color: #3498db;
    }

    /* Clickable Statistics */
    .clickable-statistic {
        cursor: pointer;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .clickable-statistic:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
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
@endsection