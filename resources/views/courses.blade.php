@extends('layouts.app')

@section('title', 'Courses — ' . ($settings->site_name ?? 'Jayalath Global'))

@section('content')

<!-- BREADCRUMB -->
<div id="breadcrumb" class="bg-darkblue division">
    <div class="container">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb white-color">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">[ Home ]</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Language Courses</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div><!-- END BREADCRUMB -->

<!-- COURSES-3 -->
<section id="courses-3" class="wide-80 courses-section division">
    <div class="container">

        <!-- SECTION TITLE -->
        <div class="row">
            <div class="col-md-12 section-title center">
                <h2 class="h2-xs">Language & Test Preparation Courses</h2>
                <p class="p-md">Prepare for your language proficiency tests with our expert instructors and comprehensive study materials.</p>
            </div>
        </div><!-- END SECTION TITLE -->

        @if($courses->count() > 0)
        <div class="row">
            @foreach($courses as $course)
            <!-- COURSE BOX -->
            <div class="col-md-6 col-lg-4">
                <div class="cbox-3 mb-40">

                    <!-- Course Image -->
                    <div class="cbox-3-img">
                        @if($course->image)
                            <img class="img-fluid" src="{{ asset($course->image) }}" alt="{{ $course->title }}" />
                        @else
                            <img class="img-fluid" src="{{ asset('images/course-1-img.jpg') }}" alt="{{ $course->title }}" />
                        @endif
                    </div>

                    <!-- Course Content -->
                    <div class="cbox-3-txt">
                        <h5 class="h5-lg darkblue-color">{{ $course->title }}</h5>
                        @if($course->country)
                            <p class="p-sm primary-color"><i class="fas fa-map-marker-alt"></i> {{ $course->country->name }}</p>
                        @endif
                        <p class="grey-color">{{ Str::limit($course->description, 100) }}</p>

                        <!-- Course Details -->
                        <ul class="cbox-3-details clearfix">
                            <li><i class="fas fa-clock primary-color"></i> {{ $course->duration }}</li>
                            <li><i class="fas fa-dollar-sign primary-color"></i> ${{ number_format($course->fee, 2) }}</li>
                        </ul>

                        <!-- View Button -->
                        <a href="{{ route('courses.show', $course->slug) }}" class="btn btn-sm btn-primary tra-black-hover mt-10">
                            View Details <i class="fas fa-caret-right"></i>
                        </a>
                    </div>

                </div>
            </div>
            @endforeach
        </div>

        <!-- PAGINATION -->
        <div class="row">
            <div class="col-md-12">
                <div class="pages-paginate">
                    {{ $courses->links() }}
                </div>
            </div>
        </div>
        @else
        <div class="row">
            <div class="col-md-12 text-center">
                <p class="grey-color">No courses available at the moment.</p>
            </div>
        </div>
        @endif

    </div><!-- End container -->
</section><!-- END COURSES-3 -->

<!-- CALL TO ACTION-4 -->
<section id="cta-4" class="bg-fixed cta-section division">
    <div class="container white-color">
        <div class="row d-flex align-items-center">

            <!-- CALL TO ACTION TEXT -->
            <div class="col-md-8 col-lg-7 offset-md-4 offset-lg-5">
                <div class="cta-txt">

                    <!-- Title -->
                    <h3 class="h3-xl">Need Help Choosing a Course?</h3>

                    <!-- Text -->
                    <p class="p-lg">Contact us for personalized guidance on test preparation and language training.</p>

                    <!-- Button -->
                    <a href="{{ route('contact') }}" class="btn btn-md btn-primary tra-white-hover btn-arrow">
                        <span>Contact Us <i class="fas fa-arrow-right"></i></span>
                    </a>

                </div>
            </div>

        </div><!-- End row -->
    </div><!-- End container -->
</section><!-- END CALL TO ACTION-4 -->

@endsection