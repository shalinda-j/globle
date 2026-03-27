@extends('layouts.app')

@section('title', ($settings->site_name ?? 'Jayalath Global') . ' — Visa & Immigration Experts')

@section('content')

<!-- HERO-3 -->
@if($hero && $hero->carousel_enabled && $hero->slides->count() > 0)
<!-- Hero Carousel -->
<section id="hero-3" class="hero-section division hero-carousel">
    <div id="heroCarousel" class="carousel slide" data-ride="carousel" data-interval="{{ $hero->carousel_interval ?? 5000 }}">
        <!-- Indicators -->
        <ol class="carousel-indicators">
            @foreach($hero->slides as $index => $slide)
                <li data-target="#heroCarousel" data-slide-to="{{ $index }}" class="{{ $loop->first ? 'active' : '' }}"></li>
            @endforeach
        </ol>

        <!-- Slides -->
        <div class="carousel-inner">
            @foreach($hero->slides as $index => $slide)
                <div class="carousel-item {{ $loop->first ? 'active' : '' }}" style="@if($slide->background_image) background-image: url({{ asset($slide->background_image) }}); @endif">
                    <div class="container">
                        <div class="row d-flex align-items-center">
                            <!-- HERO TEXT -->
                            <div class="col-lg-7 col-xl-7">
                                <div class="hero-3-txt mb-40">
                                    <!-- Title -->
                                    <h2 class="darkblue-color">{{ $slide->title }}</h2>

                                    @if($slide->points)
                                        @foreach($slide->points as $point)
                                            <!-- Text Box -->
                                            <div class="box-list">
                                                <div class="box-list-icon"><i class="fas fa-genderless"></i></div>
                                                <p class="p-md">{{ $point }}</p>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div><!-- END HERO TEXT -->

                            @if($hero->form_enabled)
                            <!-- HERO REQUEST FORM -->
                            <div class="col-lg-5 col-xl-5">
                                <div id="hero-form" class="text-center mb-40">
                                    <form name="heroRequestForm" class="row hero-request-form bg-darkblue" action="{{ route('contact.submit') }}" method="POST">
                                        @csrf

                                        <!-- Request Form Text -->
                                        <div class="col-md-12 white-color">
                                            <h5 class="h5-lg">Request Free Consultation</h5>
                                        </div>

                                        <!-- Request Form Input -->
                                        <div id="input-name" class="col-md-12">
                                            <input type="text" name="name" class="form-control name" placeholder="Enter Your Name*" required>
                                        </div>

                                        <!-- Request Form Input -->
                                        <div id="input-email" class="col-md-12">
                                            <input type="email" name="email" class="form-control email" placeholder="Enter Your Email*" required>
                                        </div>

                                        <!-- Request Form Input -->
                                        <div id="input-phone" class="col-md-12">
                                            <input type="tel" name="phone" class="form-control phone" placeholder="Enter Your Phone Number*" required>
                                        </div>

                                        <!-- Form Select -->
                                        <div id="input-visa" class="col-md-12 input-visa">
                                            <select id="inlineFormCustomSelect2" name="visa_type" class="custom-select visa" required>
                                                <option value="">Visa For</option>
                                                @foreach($countries as $country)
                                                    <option value="{{ $country->name }}">{{ $country->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <!-- Request Form Button -->
                                        <div class="col-md-12 form-btn">
                                            <button type="submit" class="btn btn-primary tra-white-hover submit">Send Request</button>
                                        </div>

                                        <!-- Request Form Message -->
                                        <div class="col-md-12 hero-form-msg text-center">
                                            <div class="sending-msg"><span class="loading"></span></div>
                                        </div>

                                    </form>
                                </div>
                            </div><!-- END HERO REQUEST FORM -->
                            @endif
                        </div><!-- End row -->
                    </div><!-- End container -->
                </div>
            @endforeach
        </div>

        <!-- Controls -->
        <a class="carousel-control-prev" href="#heroCarousel" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#heroCarousel" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </a>
    </div>
</section><!-- END HERO CAROUSEL -->
@else
<!-- Static Hero -->
<section id="hero-3" class="bg-scroll hero-section division" style="@if($hero && $hero->background_image) background-image: url({{ asset($hero->background_image) }}); @endif">
    <div class="container">
        <div class="row d-flex align-items-center">

            <!-- HERO TEXT -->
            <div class="col-lg-7 col-xl-7">
                <div class="hero-3-txt mb-40">
                    <!-- Title -->
                    <h2 class="darkblue-color">{{ $hero->title ?? 'Professional Assistance of Visas and Immigration' }}</h2>

                    @if($hero && $hero->points)
                        @foreach($hero->points as $point)
                            <!-- Text Box -->
                            <div class="box-list">
                                <div class="box-list-icon"><i class="fas fa-genderless"></i></div>
                                <p class="p-md">{{ $point }}</p>
                            </div>
                        @endforeach
                    @else
                        <div class="box-list">
                            <div class="box-list-icon"><i class="fas fa-genderless"></i></div>
                            <p class="p-md">Fringilla risus nec, luctus mauris orci auctor purus euismod pretium purus at pretium ligula rutrum viverra tortor sapien sodales</p>
                        </div>
                        <div class="box-list">
                            <div class="box-list-icon"><i class="fas fa-genderless"></i></div>
                            <p class="p-md">Quaerat sodales sapien undo euismod risus auctor egestas augue mauri undo viverra tortor sapien sodales sapien vitae donec</p>
                        </div>
                    @endif
                </div>
            </div><!-- END HERO TEXT -->

            @if($hero && $hero->form_enabled)
            <!-- HERO REQUEST FORM -->
            <div class="col-lg-5 col-xl-5">
                <div id="hero-form" class="text-center mb-40">
                    <form name="heroRequestForm" class="row hero-request-form bg-darkblue" action="{{ route('contact.submit') }}" method="POST">
                        @csrf

                        <!-- Request Form Text -->
                        <div class="col-md-12 white-color">
                            <h5 class="h5-lg">Request Free Consultation</h5>
                        </div>

                        <!-- Request Form Input -->
                        <div id="input-name" class="col-md-12">
                            <input type="text" name="name" class="form-control name" placeholder="Enter Your Name*" required>
                        </div>

                        <!-- Request Form Input -->
                        <div id="input-email" class="col-md-12">
                            <input type="email" name="email" class="form-control email" placeholder="Enter Your Email*" required>
                        </div>

                        <!-- Request Form Input -->
                        <div id="input-phone" class="col-md-12">
                            <input type="tel" name="phone" class="form-control phone" placeholder="Enter Your Phone Number*" required>
                        </div>

                        <!-- Form Select -->
                        <div id="input-visa" class="col-md-12 input-visa">
                            <select id="inlineFormCustomSelect2" name="visa_type" class="custom-select visa" required>
                                <option value="">Visa For</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->name }}">{{ $country->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Request Form Button -->
                        <div class="col-md-12 form-btn">
                            <button type="submit" class="btn btn-primary tra-white-hover submit">Send Request</button>
                        </div>

                        <!-- Request Form Message -->
                        <div class="col-md-12 hero-form-msg text-center">
                            <div class="sending-msg"><span class="loading"></span></div>
                        </div>

                    </form>
                </div>
            </div><!-- END HERO REQUEST FORM -->
            @endif

        </div><!-- End row -->
    </div><!-- End container -->
</section><!-- END HERO-3 -->
@endif

<!-- TRUST BADGE STRIP — Gen-Z social proof -->
<div class="trust-badge-strip">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-12 text-center py-1">
                <span class="badge-item"><i class="fas fa-check-circle"></i> 100% Digital Process</span>
                <span class="badge-item"><i class="fas fa-shield-alt"></i> Licensed & Certified</span>
                <span class="badge-item"><i class="fas fa-users"></i> 5,000+ Successful Placements</span>
                <span class="badge-item"><i class="fas fa-ban"></i> Zero Hidden Fees</span>
                <span class="badge-item"><i class="fas fa-headset"></i> Dedicated Support</span>
                <span class="badge-item d-none d-md-inline-flex"><i class="fas fa-globe"></i> Operating in 8+ Countries</span>
            </div>
        </div>
    </div>
</div>

<!-- CALL TO ACTION-3 -->
<section id="cta-3" class="bg-darkblue cta-section division">
    <div class="container white-color">
        <div class="row d-flex align-items-center">
            <!-- CALL TO ACTION TEXT -->
            <div class="col-lg-12">
                <div class="cta-txt text-center">
                    <h4 class="h4-xs txt-400">Need immigration & visa consultation? <a href="mailto:{{ $settings->email ?? 'info@example.com' }}">Send a request</a> for free consultation</h4>
                </div>
            </div>
        </div><!-- End row -->
    </div><!-- End container -->
</section><!-- END CALL TO ACTION-3 -->

@if($services->count() > 0)
<!-- SERVICES-4 -->
<section id="services" class="wide-70 services-section division">
    <div class="container">

        <!-- SECTION TITLE -->
        <div class="row">
            <div class="col-md-12 section-title center">
                <!-- Title -->
                <h2 class="h2-xs darkblue-color">{{ $settings->site_name ?? 'Our' }} Immigration Services</h2>
                <!-- Text -->
                <p class="p-md">We provide comprehensive immigration services to help you achieve your dreams of living and working abroad.</p>
            </div>
        </div>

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
                            <h5 class="h5-md darkblue-color">{{ $service->title }}</h5>
                            <p>{{ $service->description }}</p>
                        </div>
                    </a>
                </div>
            </div>
            @endforeach
        </div><!-- End row -->
    </div><!-- End container -->
</section><!-- END SERVICES-4 -->

<!-- HORIZONTAL GREY LINE -->
<div class="section-divider"><div class="container"><div class="row"><div class="grey-border"></div></div></div></div>
@endif

<!-- ABOUT-2 -->
<section id="about-2" class="wide-60 about-section division">
    <div class="container">
        <div class="row d-flex align-items-center">

            <!-- ABOUT IMAGE -->
            <div class="col-md-6">
                <div class="about-img text-center mb-40">
                    <!-- Image -->
                    @if($settings && $settings->about_image)
                        <img class="img-fluid" src="{{ asset($settings->about_image) }}" alt="about-image" />
                    @else
                        <img class="img-fluid" src="{{ asset('images/image-03.png') }}" alt="about-image" />
                    @endif

                    <!-- Video Link -->
                    @if($settings && $settings->about_video_url)
                        <div class="video-square">
                            <div class="video-link icon-lg primary-color">
                                <a class="video-popup2" href="{{ $settings->about_video_url }}">
                                    <span class="flaticon-159-play-button"></span>
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="video-square">
                            <div class="video-link icon-lg primary-color">
                                <a class="video-popup2" href="https://www.youtube.com/watch?v=7e90gBu4pas">
                                    <span class="flaticon-159-play-button"></span>
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- ABOUT TEXT -->
            <div class="col-md-6">
                <div class="about-2-txt pc-20 mb-40">
                    <!-- Section ID -->
                    <span class="section-id id-color">About Agency</span>

                    <!-- Title -->
                    <h3 class="h3-lg darkblue-color">{{ $settings->about_title ?? 'Consultations for prospective immigrants' }}</h3>

                    @if($settings && $settings->about_content)
                        <div class="about-content">
                            {!! $settings->about_content !!}
                        </div>
                    @else
                        <!-- INFO BOX #1 -->
                        <div class="box-list">
                            <div class="box-list-icon"><i class="fas fa-genderless"></i></div>
                            <p>An magnis nulla dolor sapien augue erat iaculis purus tempor magna ipsum vitae purus primis pretium ligula rutrum luctus blandit porta justo integer.</p>
                        </div>

                        <!-- INFO BOX #2 -->
                        <div class="box-list">
                            <div class="box-list-icon"><i class="fas fa-genderless"></i></div>
                            <p>Nemo ipsam egestas volute turpis dolores and aliquam quaerat sodales sapien undo pretium purus ligula tempus ipsum undo auctor a mauris lectus ipsum blandit</p>
                        </div>

                        <!-- INFO BOX #3 -->
                        <div class="box-list">
                            <div class="box-list-icon"><i class="fas fa-genderless"></i></div>
                            <p>Quaerat sodales sapien undo euismod purus and blandit laoreet augue an augue egestas. Augue iaculis purus and augue tempor congue magna egestas magna ligula</p>
                        </div>
                    @endif
                </div>
            </div><!-- END ABOUT TEXT -->

        </div><!-- End row -->
    </div><!-- End container -->
</section><!-- END ABOUT-2 -->

<!-- STATISTIC-2 -->
<div id="statistic-2" class="bg-blue-map wide-60 statistic-section division">
    <div class="container">

        <!-- SECTION TITLE -->
        <div class="row">
            <div class="col-md-12 section-title center white-color">
                <!-- Title -->
                <h2 class="h2-xs">Why Choose {{ $settings->site_name ?? 'Us' }}?</h2>
                <!-- Text -->
                <p class="p-md">We have helped thousands of clients achieve their immigration goals with our professional services.</p>
            </div>
        </div><!-- END SECTION TITLE -->

        <div class="row">
            @if($statistics->count() > 0)
                @foreach($statistics as $statistic)
                <!-- STATISTIC BLOCK -->
                <div class="col-md-6 col-lg-3">
                    <div class="statistic-block icon-sm{{ $statistic->link ? ' statistic-clickable' : '' }}">
                        @if($statistic->link)
                            <a href="{{ $statistic->getLinkUrl() }}" class="statistic-link">
                        @endif
                        <!-- Icon -->
                        <span class="{{ $statistic->icon ?? 'flaticon-316-mortarboard' }}"></span>
                        <!-- Text -->
                        <h5 class="primary-color"><span class="count-element">{{ $statistic->number }}</span>{{ $statistic->suffix ?? '+' }}</h5>
                        <p class="p-md">{{ $statistic->label }}</p>
                        @if($statistic->link)
                            </a>
                        @endif
                    </div>
                </div>
                @endforeach
            @else
                <!-- STATISTIC BLOCK #1 -->
                <div class="col-md-6 col-lg-3">
                    <div class="statistic-block icon-sm">
                        <!-- Icon -->
                        <span class="flaticon-316-mortarboard"></span>
                        <!-- Text -->
                        <h5 class="primary-color"><span class="count-element">820</span>+</h5>
                        <p class="p-md">Students</p>
                    </div>
                </div>

                <!-- STATISTIC BLOCK #2 -->
                <div class="col-md-6 col-lg-3">
                    <div class="statistic-block icon-sm">
                        <!-- Icon -->
                        <span class="flaticon-431-bank"></span>
                        <!-- Text -->
                        <h5 class="primary-color"><span class="count-element">127</span></h5>
                        <p class="p-md">Universities</p>
                    </div>
                </div>

                <!-- STATISTIC BLOCK #3 -->
                <div class="col-md-6 col-lg-3">
                    <div class="statistic-block icon-sm">
                        <!-- Icon -->
                        <span class="flaticon-285-internet-2"></span>
                        <!-- Text -->
                        <h5 class="primary-color"><span class="count-element">81</span></h5>
                        <p class="p-md">Countries</p>
                    </div>
                </div>

                <!-- STATISTIC BLOCK #4 -->
                <div class="col-md-6 col-lg-3">
                    <div class="statistic-block icon-sm">
                        <!-- Icon -->
                        <span class="flaticon-067-suitcase-1"></span>
                        <!-- Text -->
                        <h5 class="primary-color"><span class="count-element">969</span></h5>
                        <p class="p-md">Immigrations</p>
                    </div>
                </div>
            @endif
        </div><!-- End row -->
    </div><!-- End container -->
</div><!-- END STATISTIC-2 -->

@if($countries->count() > 0)
<!-- COUNTRIES-2 -->
<section id="countries" class="bg-tra-map bg-lightgrey wide-40 countries-section division">
    <div class="container">

        <!-- SECTION TITLE -->
        <div class="row">
            <div class="col-md-12 section-title center">
                <!-- Title -->
                <h2 class="h2-xs darkblue-color">Immigration Opportunities</h2>
                <!-- Text -->
                <p class="p-md">Explore immigration opportunities in various countries around the world.</p>
            </div>
        </div><!-- END SECTION TITLE -->

        <div class="row">
            @foreach($countries as $country)
            <!-- COUNTRY BOX -->
            <div class="col-md-6 col-lg-4">
                <div class="cbox-2">
                    <!-- Flag -->
                    <div class="country-flag">
                        @if($country->flag_image)
                            <img src="{{ asset($country->flag_image) }}" alt="{{ $country->name }}"/>
                        @endif
                        <h5 class="h5-xl darkblue-color">{{ $country->name }}</h5>
                    </div>

                    <!-- Text -->
                    <p class="p-sm">{{ $country->description }}</p>

                    <!-- Links List -->
                    <ul class="links-list darkblue-color">
                        @if($country->links)
                            @foreach($country->links as $link)
                                @php
                                    $linkUrl = $link['url'] ?? '#';
                                    $linkUrl = !str_starts_with($linkUrl, 'http') && !str_starts_with($linkUrl, '#') ? url($linkUrl) : $linkUrl;
                                @endphp
                                <li><a href="{{ $linkUrl }}">{{ $link['text'] ?? '' }} <i class="fas fa-caret-right"></i></a></li>
                            @endforeach
                        @endif
                        <li><a href="{{ route('countries.show', $country->slug) }}">Read More <i class="fas fa-caret-right"></i></a></li>
                    </ul>
                </div>
            </div>
            @endforeach
        </div><!-- End row -->
    </div><!-- End container -->
</section><!-- END COUNTRIES-2 -->
@endif

@if($galleries->count() > 0)
<!-- GALLERY SECTION -->
<section id="gallery" class="wide-70 gallery-section division">
    <div class="container">

        <!-- SECTION TITLE -->
        <div class="row">
            <div class="col-md-12 section-title center">
                <!-- Title -->
                <h2 class="h2-xs darkblue-color">Our Gallery</h2>
                <!-- Text -->
                <p class="p-md">Take a look at our work, events, and team.</p>
            </div>
        </div><!-- END SECTION TITLE -->

        <div class="row gallery-grid">
            @foreach($galleries as $item)
            <!-- GALLERY ITEM -->
            <div class="col-md-6 col-lg-3">
                <div class="gallery-item">
                    <a href="{{ asset($item->image) }}" class="gallery-popup" title="{{ $item->title }}">
                        <img src="{{ asset($item->image) }}" alt="{{ $item->alt_text ?? $item->title }}" class="img-fluid">
                        <div class="gallery-overlay">
                            <div class="gallery-overlay-content">
                                <h5>{{ $item->title }}</h5>
                                @if($item->category)
                                    <span class="gallery-category">{{ ucfirst($item->category) }}</span>
                                @endif
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            @endforeach
        </div><!-- End row -->
    </div><!-- End container -->
</section><!-- END GALLERY SECTION -->
@endif

@if($partners->count() > 0)
<!-- BRANDS-2 -->
<div id="brands-2" class="wide-100 brands-section division">
    <div class="container">
        <!-- TEXT -->
        <div class="row">
            <div class="col-md-12 text-center mb-10">
                <h5 class="h5-md grey-color">We partner with companies of all sizes, all around the world</h5>
            </div>
        </div>

        <!-- BRANDS HOLDER -->
        <div class="row brands-holder">
            @foreach($partners as $partner)
            <!-- BRAND LOGO IMAGE -->
            <div class="col-sm-6 col-md-3 {{ $loop->iteration <= 4 ? 'b-bottom' : '' }} {{ $loop->iteration % 4 != 0 ? 'b-right' : '' }}">
                <div class="brand-logo">
                    @if($partner->website)
                        <a href="{{ $partner->website }}" target="_blank" rel="noopener noreferrer" title="{{ $partner->name }}">
                    @endif
                    @if($partner->logo)
                        <img class="img-fluid" src="{{ asset($partner->logo) }}" alt="{{ $partner->name }}" />
                    @endif
                    @if($partner->website)
                        </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div><!-- END BRANDS HOLDER -->
    </div><!-- End container -->
</div><!-- END BRANDS-2 -->
@endif

<!-- CALL TO ACTION-4 -->
@if($ctaSection)
@section('cta_styles')
@if($ctaSection->background_image)
<style>
    #cta-4 {
        background-image: url('{{ asset($ctaSection->background_image) }}') !important;
    }
</style>
@endif
@endsection
@endif
<section id="cta-4" class="bg-fixed cta-section division">
    <div class="container white-color">
        <div class="row d-flex align-items-center">
            <!-- CALL TO ACTION TEXT -->
            <div class="col-md-8 col-lg-7 offset-md-4 offset-lg-5">
                <div class="cta-txt">
                    <!-- Title -->
                    <h3 class="h3-xl">{{ $ctaSection->title ?? 'Consultations for prospective immigrants' }}</h3>

                    <!-- Text -->
                    <p class="p-lg">{{ $ctaSection->description ?? 'Aliquam a augue suscipit, luctus neque purus ipsum neque dolor primis libero tempus, and blandit ligula varius' }}</p>

                    <!-- Button -->
                    <a href="{{ $ctaSection->button_link ?? 'mailto:' . ($settings->email ?? 'info@example.com') }}" class="btn btn-md btn-primary tra-white-hover btn-arrow">
                        <span>{{ $ctaSection->button_text ?? 'Get Consultation' }} <i class="fas fa-arrow-right"></i></span>
                    </a>
                </div>
            </div>
        </div><!-- End row -->
    </div><!-- End container -->
</section><!-- END CALL TO ACTION-4 -->

@if($faqs->count() > 0)
<!-- FAQs-1 -->
<section id="faqs" class="wide-100 faqs-section division">
    <div class="container">

        <!-- SECTION TITLE -->
        <div class="row">
            <div class="col-md-12 section-title center">
                <!-- Title -->
                <h2 class="h2-xs darkblue-color">Have Questions? Look Here</h2>
                <!-- Text -->
                <p class="p-md">Find answers to commonly asked questions about immigration and visa services.</p>
            </div>
        </div><!-- END SECTION TITLE -->

        <!-- QUESTIONS HOLDER -->
        <div class="row">
            <div class="col-lg-10 offset-lg-1">
                <div id="accordion" role="tablist">
                    @foreach($faqs as $faq)
                    <!-- QUESTION -->
                    <div class="card">
                        <!-- Question -->
                        <div class="card-header" role="tab" id="heading{{ $loop->iteration }}">
                            <h5 class="h5-sm darkblue-color">
                                <a data-toggle="collapse" href="#collapse{{ $loop->iteration }}" role="button" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="collapse{{ $loop->iteration }}" class="{{ $loop->first ? '' : 'collapsed' }}">
                                    <span>{{ $loop->iteration }}.</span> {{ $faq->question }}
                                </a>
                            </h5>
                        </div>

                        <!-- Answer -->
                        <div id="collapse{{ $loop->iteration }}" class="collapse {{ $loop->first ? 'show' : '' }}" role="tabpanel" aria-labelledby="heading{{ $loop->iteration }}" data-parent="#accordion">
                            <div class="card-body">
                                <p>{!! $faq->answer !!}</p>
                            </div>
                        </div>
                    </div><!-- END QUESTION -->
                    @endforeach
                </div><!-- END ACCORDION -->
            </div><!-- End col-x -->
        </div><!-- END QUESTIONS HOLDER -->

        <!-- MORE QUESTIONS BUTTON -->
        <div class="row">
            <div class="col-md-12 text-center more-questions">
                <h5 class="h5-md">Still have a question? <a href="{{ route('faqs') }}" class="darkblue-color">Ask your question here</a></h5>
            </div>
        </div>

    </div><!-- End container -->
</section><!-- END FAQs-1 -->
@endif

@if($testimonials->count() > 0)
<!-- TESTIMONIALS-1 -->
<section id="testimonials" class="bg-tra-city bg-lightgrey wide-100 reviews-section division">
    <div class="container">

        <!-- SECTION TITLE -->
        <div class="row">
            <div class="col-md-12 section-title center">
                <!-- Title -->
                <h2 class="h2-xs darkblue-color">What Our Clients Say</h2>
                <!-- Text -->
                <p class="p-md">Read what our satisfied clients have to say about our immigration services.</p>
            </div>
        </div><!-- END SECTION TITLE -->

        <!-- TESTIMONIALS CONTENT -->
        <div class="row">
            <div class="col-md-12">
                <div class="owl-carousel owl-theme reviews-holder">
                    @foreach($testimonials as $testimonial)
                    <!-- TESTIMONIAL -->
                    <div class="review-1">
                        <!-- Testimonial Author -->
                        <div class="author-data clearfix">
                            <!-- Author Avatar -->
                            <div class="testimonial-avatar">
                                @if($testimonial->avatar)
                                    <img src="{{ asset($testimonial->avatar) }}" alt="{{ $testimonial->name }}">
                                @else
                                    <img src="{{ asset('images/review-author-1.jpg') }}" alt="{{ $testimonial->name }}">
                                @endif
                            </div>

                            <!-- Author Data -->
                            <div class="review-author">
                                <h5 class="h5-sm">{{ $testimonial->name }}</h5>
                                <span>({{ $testimonial->visa->title ?? $testimonial->country->name ?? $testimonial->visa_type ?? 'General' }})</span>
                            </div>
                        </div><!-- End Testimonial Author -->

                        <!-- Testimonial Text -->
                        <p>{{ $testimonial->content }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div><!-- END TESTIMONIALS CONTENT -->

    </div><!-- End container -->
</section><!-- END TESTIMONIALS-1 -->
@endif

@endsection

@push('styles')
<style>
/* Hero Carousel Styles */
.hero-carousel .carousel-inner {
    height: 100%;
}
.hero-carousel .carousel-item {
    height: 600px;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}
.hero-carousel .carousel-item .container {
    height: 100%;
    display: flex;
    align-items: center;
}

/* Gallery Styles */
.gallery-item {
    position: relative;
    overflow: hidden;
    border-radius: 8px;
    margin-bottom: 20px;
}
.gallery-item img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    transition: transform 0.3s ease;
}
.gallery-item:hover img {
    transform: scale(1.1);
}
.gallery-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.6);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}
.gallery-item:hover .gallery-overlay {
    opacity: 1;
}
.gallery-overlay-content {
    text-align: center;
    color: white;
}
.gallery-overlay-content h5 {
    color: white;
    margin-bottom: 5px;
}
.gallery-category {
    font-size: 12px;
    background: rgba(255,255,255,0.2);
    padding: 3px 10px;
    border-radius: 20px;
}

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

/* Partner Styles */
.brand-logo a {
    display: block;
}
.brand-logo img {
    transition: transform 0.3s ease;
}
.brand-logo:hover img {
    transform: scale(1.1);
}
</style>
@endpush

@push('scripts')
<script src="{{ asset('js/hero-request-form.js') }}"></script>
<script>
$(document).ready(function() {
    // Initialize carousel
    $('.carousel').carousel({
        interval: {{ $hero->carousel_interval ?? 5000 }}
    });

    // Gallery lightbox
    $('.gallery-popup').magnificPopup({
        type: 'image',
        gallery: {
            enabled: true
        }
    });
});
</script>
@endpush