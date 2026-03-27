@extends('layouts.app')

@section('title', $course->title . ' — ' . ($settings->site_name ?? 'Jayalath Global'))

@section('content')

<!-- BREADCRUMB -->
<div id="breadcrumb" class="bg-darkblue division">
    <div class="container">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb white-color">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">[ Home ]</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('courses') }}">All Courses</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $course->title }}</li>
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
                    <h3 class="h3-md darkblue-color">{{ $course->title }}</h3>

                    <!-- ABOUT BOXES -->
                    <div class="a-9-boxes row bg-lightgrey d-flex align-items-center">

                        <!-- ABOUT BOX #1 -->
                        <div class="col-md-3">
                            <div class="a9-box icon-xs">
                                <!-- Icon -->
                                <div class="a9-icon grey-color"><span class="flaticon-358-wall-clock-1"></span></div>
                                <!-- Text -->
                                <div class="a9-txt">
                                    <p class="grey-color txt-400">Duration</p>
                                    <p class="blue-color">{{ $course->duration }}</p>
                                </div>
                            </div>
                        </div>

                        @if($course->country)
                        <!-- ABOUT BOX #2 -->
                        <div class="col-md-3">
                            <div class="a9-box icon-xs">
                                <!-- Icon -->
                                <div class="a9-icon grey-color"><span class="flaticon-285-internet-2"></span></div>
                                <!-- Text -->
                                <div class="a9-txt">
                                    <p class="grey-color txt-400">Country</p>
                                    <p class="blue-color">{{ $course->country->name }}</p>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- ABOUT BOX #3 -->
                        <div class="col-md-3">
                            <div class="a9-box icon-xs">
                                <!-- Icon -->
                                <div class="a9-icon grey-color"><span class="flaticon-151-presentation"></span></div>
                                <!-- Text -->
                                <div class="a9-txt">
                                    <p class="grey-color txt-400">Assessment</p>
                                    <p class="blue-color">Yes</p>
                                </div>
                            </div>
                        </div>

                        <!-- ABOUT BOX #4 -->
                        <div class="col-md-3">
                            <div class="a9-box icon-xs">
                                <!-- Icon -->
                                <div class="a9-icon grey-color"><span class="flaticon-360-clipboard"></span></div>
                                <!-- Text -->
                                <div class="a9-txt">
                                    <p class="grey-color txt-400">Fee</p>
                                    <p class="blue-color">${{ number_format($course->fee, 2) }}</p>
                                </div>
                            </div>
                        </div>

                    </div><!-- END ABOUT BOXES -->

                    <!-- Text -->
                    <p class="mt-30 grey-color">{!! nl2br(e($course->description)) !!}</p>

                    <!-- CTA -->
                    <div class="course-cta mt-40">
                        <h4 class="h4-sm darkblue-color">Ready to Enroll?</h4>
                        <p class="grey-color">Contact us to enroll in {{ $course->title }} or get more information.</p>
                        <a href="{{ route('contact') }}" class="btn btn-md btn-primary tra-black-hover">
                            Enroll Now <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                </div>
            </div><!-- END ABOUT TEXT -->

            <!-- SIDEBAR -->
            <aside id="sidebar" class="col-lg-4">

                <!-- SIDEBAR CATEGORIES -->
                <div class="blog-categories sidebar-div mb-50">
                    <!-- Title -->
                    <h5 class="h5-lg">Courses Categories:</h5>
                    <!-- List -->
                    <ul class="blog-category-list clearfix">
                        <li><a href="#" class="txt-400"><i class="fas fa-angle-double-right primary-color"></i> IELTS</a></li>
                        <li><a href="#" class="txt-400"><i class="fas fa-angle-double-right primary-color"></i> TOEFL</a></li>
                        <li><a href="#" class="txt-400"><i class="fas fa-angle-double-right primary-color"></i> PTE Coaching</a></li>
                        <li><a href="#" class="txt-400"><i class="fas fa-angle-double-right primary-color"></i> SAT</a></li>
                        <li><a href="#" class="txt-400"><i class="fas fa-angle-double-right primary-color"></i> Spoken English</a></li>
                    </ul>
                </div>

                <!-- SIDEBAR COUNTRIES -->
                <div class="sidebar-countries sidebar-div mb-50">
                    <!-- Title -->
                    <h5 class="h5-lg">Popular Countries:</h5>
                    <!-- List -->
                    <ul class="sidebar-country-list clearfix">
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

            </aside><!-- END SIDEBAR -->

        </div><!-- End row -->
    </div><!-- End container -->
</section><!-- END ABOUT-9 -->

<!-- HORIZONTAL GREY LINE -->
<div class="section-divider"><div class="container"><div class="row"><div class="grey-border"></div></div></div></div>

<!-- SERVICES-9 -->
<section id="services-9" class="wide-100 services-section division">
    <div class="container">

        <!-- SECTION TITLE -->
        <div class="row">
            <div class="col-md-12 section-title center">
                <h2 class="h2-xs">Our Most Popular Courses</h2>
                <p class="p-md">Explore our range of language and test preparation courses.</p>
            </div>
        </div><!-- END SECTION TITLE -->

        @if($otherCourses->count() > 0)
        <!-- SERVICE BOXES CAROUSEL -->
        <div class="row">
            <div class="col-lg-12">
                <div class="owl-carousel owl-theme owl-loaded services-carousel">
                    @foreach($otherCourses as $otherCourse)
                    <!-- SERVICE BOX -->
                    <div class="sbox-9 sbox-9-color">
                        <!-- Image -->
                        @if($otherCourse->image)
                            <img class="img-fluid" src="{{ asset($otherCourse->image) }}" alt="{{ $otherCourse->title }}" />
                        @else
                            <img class="img-fluid" src="{{ asset('images/course-1-img.jpg') }}" alt="{{ $otherCourse->title }}" />
                        @endif

                        <!-- Text -->
                        <div class="sbox-9-txt">
                            <!-- Title -->
                            <h5 class="h5-lg">{{ $otherCourse->title }}</h5>
                            <!-- Text -->
                            <p class="p-sm">{{ Str::limit($otherCourse->description, 80) }}</p>
                            <!--Link -->
                            <a href="{{ route('courses.show', $otherCourse->slug) }}">Read More <i class="fas fa-caret-right"></i></a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div><!-- END SERVICE BOXES CAROUSEL -->
        @endif

    </div><!-- End container -->
</section><!-- END SERVICES-9 -->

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

                    <!-- Section ID -->
                    <span class="section-id id-color">Overseas Education</span>

                    <!-- Title -->
                    <h2 class="h2-xs">Looking for Quality Abroad Education?</h2>

                    <!-- Text -->
                    <p class="p-md">We partner with over 350+ universities across 17 countries to help you find the perfect educational opportunity abroad.</p>

                    <!-- Small Title -->
                    <h5 class="h5-lg">350+ Universities in 17 Countries:</h5>

                    <!-- Flags list -->
                    <ul class="flags-list">
                        @foreach($popularCountries as $country)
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