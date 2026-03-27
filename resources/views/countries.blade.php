@extends('layouts.app')

@section('title', 'Countries — ' . ($settings->site_name ?? 'Jayalath Global'))

@section('content')

<!-- BREADCRUMB -->
<div id="breadcrumb" class="bg-darkblue division">
    <div class="container">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb white-color">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">[ Home ]</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Country List</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div><!-- END BREADCRUMB -->

<!-- COUNTRIES-1 -->
<section id="countries-1" class="wide-40 countries-section division">
    <div class="container">

        <!-- SECTION TITLE -->
        <div class="row">
            <div class="col-md-12 section-title center">
                <h2 class="h2-xs">Immigration Opportunities</h2>
                <p class="p-md">Explore immigration opportunities in top destinations around the world.</p>
            </div>
        </div><!-- END SECTION TITLE -->

        @if($countries->count() > 0)
        <div class="row">
            @foreach($countries as $country)
            <!-- COUNTRY BOX -->
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="cbox-1">

                    <!-- Flag -->
                    <div class="country-flag">
                        @if($country->flag_image)
                            <img src="{{ asset($country->flag_image) }}" alt="{{ $country->name }}"/>
                        @endif
                        <h5 class="h5-lg">{{ $country->name }}</h5>
                    </div>

                    <!-- Text -->
                    <p class="p-sm grey-color">{{ Str::limit($country->description, 100) }}</p>

                    <!-- Links List -->
                    <ul class="links-list darkblue-color">
                        @if($country->visas->count() > 0)
                            @foreach($country->visas->take(3) as $visa)
                            <li>
                                <a href="{{ route('visas.show', $visa->slug) }}">
                                    {{ $visa->title }} <i class="fas fa-caret-right"></i>
                                </a>
                            </li>
                            @endforeach
                        @endif
                        <li>
                            <a href="{{ route('countries.show', $country->slug) }}">
                                Read More <i class="fas fa-caret-right"></i>
                            </a>
                        </li>
                    </ul>

                </div>
            </div>
            @endforeach
        </div>

        <!-- PAGINATION -->
        <div class="row">
            <div class="col-md-12">
                <div class="pages-paginate">
                    {{ $countries->links() }}
                </div>
            </div>
        </div>
        @else
        <div class="row">
            <div class="col-md-12 text-center">
                <p class="grey-color">No countries available at the moment.</p>
            </div>
        </div>
        @endif

    </div><!-- End container -->
</section><!-- END COUNTRIES-1 -->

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