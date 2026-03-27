@extends('layouts.app')

@section('title', 'FAQs — ' . ($settings->site_name ?? 'Jayalath Global'))

@section('content')

<!-- BREADCRUMB -->
<div id="breadcrumb" class="bg-darkblue division">
    <div class="container">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb white-color">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">[ Home ]</a></li>
                        <li class="breadcrumb-item active" aria-current="page">FAQs</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div><!-- END BREADCRUMB -->

<!-- FAQS PAGE -->
<section id="faqs-page" class="wide-80 faqs-section division">
    <div class="container">

        <!-- SECTION TITLE -->
        <div class="row">
            <div class="col-md-12 section-title center">
                <h2 class="h2-xs">Frequently Asked Questions</h2>
                <p class="p-md">Find answers to common questions about immigration and visa services.</p>
            </div>
        </div>

        @if($categories->count() > 0)
            @foreach($categories as $category)
                @if($category->faqs->count() > 0)
                <!-- FAQ CATEGORY -->
                <div class="faq-category mb-50">
                    <h4 class="h4-md darkblue-color mb-30">
                        <i class="fas fa-folder primary-color"></i> {{ $category->name }}
                    </h4>

                    <div class="faq-accordion">
                        @foreach($category->faqs as $faq)
                        <!-- FAQ ITEM -->
                        <div class="faq-item mb-20">
                            <div class="faq-question" data-toggle="collapse" data-target="#faq-{{ $faq->id }}">
                                <h5 class="h5-sm darkblue-color">
                                    <i class="fas fa-plus primary-color"></i>
                                    {{ $faq->question }}
                                </h5>
                            </div>
                            <div id="faq-{{ $faq->id }}" class="faq-answer collapse">
                                <p class="grey-color">{!! nl2br(e($faq->answer)) !!}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            @endforeach
        @else
        <div class="row">
            <div class="col-md-12 text-center">
                <p class="grey-color">No FAQs available at the moment.</p>
            </div>
        </div>
        @endif

        <!-- STILL HAVE QUESTION -->
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="faq-cta mt-40 p-40 bg-lightgrey">
                    <h4 class="h4-md darkblue-color">Still Have Questions?</h4>
                    <p class="grey-color">Can't find the answer you're looking for? Feel free to contact us.</p>
                    <a href="{{ route('contact') }}" class="btn btn-md btn-primary tra-black-hover mt-10">
                        Contact Us <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

    </div><!-- End container -->
</section><!-- END FAQS PAGE -->

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // FAQ Accordion
        $('.faq-question').click(function() {
            var icon = $(this).find('i');
            if (icon.hasClass('fa-plus')) {
                icon.removeClass('fa-plus').addClass('fa-minus');
            } else {
                icon.removeClass('fa-minus').addClass('fa-plus');
            }
        });
    });
</script>
@endpush