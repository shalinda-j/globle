@extends('layouts.app')

@section('title', 'About Us — ' . ($settings->site_name ?? 'Jayalath Global'))

@section('content')

<!-- BREADCRUMB -->
<div id="breadcrumb" class="bg-darkblue division">
    <div class="container">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb white-color">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">[ Home ]</a></li>
                        <li class="breadcrumb-item active" aria-current="page">About Us</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div><!-- END BREADCRUMB -->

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
                    @endif
                </div>
            </div>

            <!-- ABOUT TEXT -->
            <div class="col-md-6">
                <div class="about-2-txt pc-20 mb-40">
                    <!-- Section ID -->
                    <span class="section-id id-color">{{ $settings->about_subtitle ?? 'About Agency' }}</span>

                    <!-- Title -->
                    <h3 class="h3-lg darkblue-color">{{ $settings->about_title ?? 'Consultations for prospective immigrants' }}</h3>

                    <!-- Content -->
                    @if($settings && $settings->about_content)
                        <p class="grey-color">{!! $settings->about_content !!}</p>
                    @else
                        <!-- INFO BOX #1 -->
                        <div class="box-list">
                            <div class="box-list-icon"><i class="fas fa-genderless"></i></div>
                            <p class="grey-color">An magnis nulla dolor sapien augue erat iaculis purus tempor magna ipsum vitae purus primis pretium ligula rutrum luctus blandit porta justo integer. Feugiat a primis ultrice ligula risus auctor rhoncus purus ipsum primis</p>
                        </div>

                        <!-- INFO BOX #2 -->
                        <div class="box-list">
                            <div class="box-list-icon"><i class="fas fa-genderless"></i></div>
                            <p class="grey-color">Nemo ipsam egestas volute turpis dolores and aliquam quaerat sodales sapien undo pretium purus ligula tempus ipsum undo auctor a mauris lectus ipsum blandit porta justo integer</p>
                        </div>

                        <!-- INFO BOX #3 -->
                        <div class="box-list">
                            <div class="box-list-icon"><i class="fas fa-genderless"></i></div>
                            <p class="grey-color">Quaerat sodales sapien undo euismod purus and blandit laoreet augue an augue egestas. Augue iaculis purus and augue tempor congue magna egestas magna ligula rutrum luctus risus ultrice undo luctus integer</p>
                        </div>
                    @endif
                </div>
            </div><!-- END ABOUT TEXT -->

        </div><!-- End row -->
    </div><!-- End container -->
</section><!-- END ABOUT-2 -->

<!-- ABOUT-4 -->
<section id="about-4" class="bg-lightgrey bg-tra-city pt-100 about-section division">
    <div class="container">
        <div class="row d-flex align-items-center">

            <!-- ABOUT TEXT -->
            <div class="col-lg-7 col-xl-6">
                <div class="about-4-txt mb-40">
                    <!-- Section ID -->
                    <span class="section-id id-color">{{ $settings->advisors_subtitle ?? 'Professional Advisors' }}</span>

                    <!-- Title -->
                    <h3 class="h3-lg darkblue-color">{{ $settings->advisors_title ?? 'We provide the best consulting services in the industry since 2009' }}</h3>

                    @if($settings && $settings->advisors_content)
                        {!! $settings->advisors_content !!}
                    @else
                        <!-- Text #1 -->
                        <div class="box-list">
                            <div class="box-list-icon"><i class="fas fa-genderless"></i></div>
                            <p class="grey-color">Fringilla risus nec, luctus mauris orci auctor purus euismod pretium purus at pretium ligula rutrum viverra tortor sapien sodales pretium purus pretium. An magnis nulla dolor sapien augue erat iaculis</p>
                        </div>

                        <!-- Text #2 -->
                        <div class="box-list">
                            <div class="box-list-icon"><i class="fas fa-genderless"></i></div>
                            <p class="grey-color">Quaerat sodales sapien undo euismod risus auctor egestas augue mauri undo viverra tortor sapien sodales sapien and vitae donec gravida donec enim blandit ipsum at porta justo integer</p>
                        </div>
                    @endif

                    <!-- Button -->
                    @if($settings && $settings->phone)
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->phone) }}" class="btn btn-md btn-primary black-hover">
                            Call: {{ $settings->phone }}
                        </a>
                    @endif
                </div>
            </div><!-- END ABOUT TEXT -->

            <!-- SERVICES IMAGE -->
            <div class="col-lg-5 col-xl-5 offset-xl-1">
                <div class="about-4-img text-center">
                    @if($settings && $settings->advisors_image)
                        <img class="img-fluid" src="{{ asset($settings->advisors_image) }}" alt="about-image" />
                    @else
                        <img class="img-fluid" src="{{ asset('images/image-04.png') }}" alt="about-image" />
                    @endif
                </div>
            </div>

        </div><!-- End row -->
    </div><!-- End container -->
</section><!-- END ABOUT-4 -->

<!-- STATISTIC-2 -->
<div id="statistic-2" class="bg-blue-map wide-60 statistic-section division">
    <div class="container">

        <!-- SECTION TITLE -->
        <div class="row">
            <div class="col-md-12 section-title center white-color">
                <!-- Title -->
                <h2 class="h2-xs">Why Choose {{ $settings->site_name ?? 'Us' }}?</h2>
                <!-- Text -->
                <p class="p-md">Cursus porta, feugiat primis in ultrice ligula risus auctor tempus dolor feugiat, felis lacinia risus interdum auctor id viverra dolor iaculis luctus placerat and massa</p>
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
                        <span class="flaticon-316-mortarboard"></span>
                        <h5 class="primary-color"><span class="count-element">820</span>+</h5>
                        <p class="p-md">Students</p>
                    </div>
                </div>

                <!-- STATISTIC BLOCK #2 -->
                <div class="col-md-6 col-lg-3">
                    <div class="statistic-block icon-sm">
                        <span class="flaticon-431-bank"></span>
                        <h5 class="primary-color"><span class="count-element">127</span></h5>
                        <p class="p-md">Universities</p>
                    </div>
                </div>

                <!-- STATISTIC BLOCK #3 -->
                <div class="col-md-6 col-lg-3">
                    <div class="statistic-block icon-sm">
                        <span class="flaticon-285-internet-2"></span>
                        <h5 class="primary-color"><span class="count-element">81</span></h5>
                        <p class="p-md">Countries</p>
                    </div>
                </div>

                <!-- STATISTIC BLOCK #4 -->
                <div class="col-md-6 col-lg-3">
                    <div class="statistic-block icon-sm">
                        <span class="flaticon-067-suitcase-1"></span>
                        <h5 class="primary-color"><span class="count-element">969</span></h5>
                        <p class="p-md">Immigrations</p>
                    </div>
                </div>
            @endif
        </div><!-- End row -->
    </div><!-- End container -->
</div><!-- END STATISTIC-2 -->

@if($services->count() > 0)
<!-- SERVICES-4 -->
<section id="services-4" class="wide-70 services-section division">
    <div class="container">

        <!-- SECTION TITLE -->
        <div class="row">
            <div class="col-md-12 section-title center">
                <!-- Title -->
                <h2 class="h2-xs darkblue-color">Our Services</h2>
                <!-- Text -->
                <p class="p-md">We provide comprehensive immigration services to help you achieve your dreams.</p>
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
                            <p class="grey-color">{{ $service->description }}</p>
                        </div>
                    </a>
                </div>
            </div>
            @endforeach
        </div><!-- End row -->
    </div><!-- End container -->
</section><!-- END SERVICES-4 -->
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

                        <!-- Rating Stars -->
                        @if($testimonial->rating)
                        <div class="testimonial-rating">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $testimonial->rating)
                                    <i class="fas fa-star" style="color: #ffc107;"></i>
                                @else
                                    <i class="far fa-star" style="color: #ffc107;"></i>
                                @endif
                            @endfor
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div><!-- END TESTIMONIALS CONTENT -->

    </div><!-- End container -->
</section><!-- END TESTIMONIALS-1 -->
@endif

<!-- TEAM SECTION -->
@if($teamMembers->count() > 0)
<section id="team" class="wide-70 team-section division">
    <div class="container">

        <!-- SECTION TITLE -->
        <div class="row">
            <div class="col-md-12 section-title center">
                <!-- Title -->
                <h2 class="h2-xs darkblue-color">Our Professional Team</h2>
                <!-- Text -->
                <p class="p-md">Meet our experienced team of immigration consultants dedicated to helping you succeed.</p>
            </div>
        </div>

        <div class="row">
            @foreach($teamMembers as $member)
            <!-- TEAM MEMBER -->
            <div class="col-md-6 col-lg-3">
                <div class="team-member mb-40">
                    <!-- Member Image -->
                    <div class="team-member-img">
                        @if($member->image)
                            <img class="img-fluid" src="{{ asset($member->image) }}" alt="{{ $member->name }}" />
                        @else
                            <img class="img-fluid" src="{{ asset('images/team-1.jpg') }}" alt="{{ $member->name }}" />
                        @endif
                    </div>
                    <!-- Member Data -->
                    <div class="team-member-data">
                        <h5 class="h5-sm darkblue-color">{{ $member->name }}</h5>
                        <span class="grey-color">{{ $member->position }}</span>

                        <!-- Member Bio -->
                        @if($member->bio)
                        <p class="team-member-bio grey-color mt-10" style="font-size: 13px; line-height: 1.5;">
                            {{ Str::limit($member->bio, 100) }}
                        </p>
                        @endif

                        <!-- Contact Info -->
                        @if($member->email || $member->phone)
                        <div class="team-contact mt-10" style="font-size: 12px;">
                            @if($member->email)
                                <a href="mailto:{{ $member->email }}" class="grey-color">
                                    <i class="far fa-envelope mr-5"></i> {{ $member->email }}
                                </a>
                            @endif
                            @if($member->phone)
                                <br>
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $member->phone) }}" class="grey-color">
                                    <i class="fas fa-phone mr-5"></i> {{ $member->phone }}
                                </a>
                            @endif
                        </div>
                        @endif

                        <!-- Social Links -->
                        @if($member->social_links)
                        <div class="team-social-links mt-10">
                            @isset($member->social_links['linkedin'])
                                <a href="{{ $member->social_links['linkedin'] }}" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a>
                            @endisset
                            @isset($member->social_links['twitter'])
                                <a href="{{ $member->social_links['twitter'] }}" target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter"></i></a>
                            @endisset
                            @isset($member->social_links['facebook'])
                                <a href="{{ $member->social_links['facebook'] }}" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a>
                            @endisset
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div><!-- End row -->
    </div><!-- End container -->
</section><!-- END TEAM SECTION -->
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
                    @if($partner->name)
                        <p class="partner-name mt-2 grey-color" style="font-size: 12px;">{{ $partner->name }}</p>
                    @endif
                </div>
            </div>
            @endforeach
        </div><!-- END BRANDS HOLDER -->
    </div><!-- End container -->
</div><!-- END BRANDS-2 -->
@endif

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
                    <!-- Title -->
                    <h3 class="h3-xl">{{ $ctaSection->title ?? 'Ready to Start Your Journey?' }}</h3>

                    <!-- Text -->
                    <p class="p-lg">{{ $ctaSection->description ?? 'Contact us today for a free consultation and take the first step towards your immigration goals.' }}</p>

                    <!-- Button -->
                    <a href="{{ $ctaSection->button_link ?? route('contact') }}" class="btn btn-md btn-primary tra-white-hover btn-arrow">
                        <span>{{ $ctaSection->button_text ?? 'Contact Us' }} <i class="fas fa-arrow-right"></i></span>
                    </a>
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

/* Team Member Styles */
.team-member {
    transition: transform 0.3s ease;
}
.team-member:hover {
    transform: translateY(-5px);
}
.team-member-img {
    overflow: hidden;
    border-radius: 8px;
}
.team-member-img img {
    transition: transform 0.3s ease;
}
.team-member:hover .team-member-img img {
    transform: scale(1.05);
}
.team-social-links a {
    display: inline-block;
    width: 30px;
    height: 30px;
    line-height: 30px;
    text-align: center;
    background: #f5f5f5;
    border-radius: 50%;
    margin-right: 5px;
    color: #666;
    transition: all 0.3s ease;
}
.team-social-links a:hover {
    background: var(--primary-color, #2563eb);
    color: white;
}
.team-contact a {
    display: block;
    margin-bottom: 3px;
}
.team-contact a:hover {
    color: var(--primary-color, #2563eb) !important;
}

/* Partner Styles */
.brand-logo {
    transition: transform 0.3s ease;
}
.brand-logo:hover {
    transform: scale(1.1);
}
.brand-logo a {
    display: block;
}
.partner-name {
    text-align: center;
    margin-top: 8px;
}
</style>
@endpush