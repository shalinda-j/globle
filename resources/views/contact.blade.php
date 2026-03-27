@extends('layouts.app')

@section('title', 'Contact Us — ' . ($settings->site_name ?? 'Jayalath Global'))

@php
    $settings = \App\Models\SiteSetting::current();
@endphp

@section('content')

<!-- BREADCRUMB -->
<div id="breadcrumb" class="bg-darkblue division">
    <div class="container">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb white-color">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">[ Home ]</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div><!-- END BREADCRUMB -->

<!-- CONTACTS-1 -->
<section id="contacts-1" class="wide-60 contacts-section division">
    <div class="container">

        <!-- SECTION TITLE -->
        <div class="row">
            <div class="col-md-12 section-title center">
                <h2 class="h2-xs">{{ $settings->contact_form_title ?? 'Get In Touch' }}</h2>
                <p class="p-md">{{ $settings->contact_form_subtitle ?? 'Have questions about immigration? Contact us today and our team will be happy to assist you.' }}</p>
            </div>
        </div>

        <div class="row">

            <!-- CONTACT FORM -->
            <div class="col-lg-8 col-xl-8">
                <div class="contact-form-holder mb-40">

                    <!-- Title -->
                    <h5 class="h5-lg darkblue-color">Send A Message</h5>

                    <!-- Text -->
                    <p class="p-md grey-color mb-30">Fill out the form below and we'll get back to you as soon as possible.</p>

                    <!-- Contact Form -->
                    <form name="contactForm" class="row contact-form" action="{{ route('contact.submit') }}" method="POST">
                        @csrf

                        <!-- Form Input -->
                        <div id="input-name" class="col-lg-6">
                            <input type="text" name="name" class="form-control name" placeholder="Your Name*" required>
                        </div>

                        <!-- Form Input -->
                        <div id="input-email" class="col-lg-6">
                            <input type="email" name="email" class="form-control email" placeholder="Your Email*" required>
                        </div>

                        <!-- Form Input -->
                        <div id="input-phone" class="col-lg-6">
                            <input type="tel" name="phone" class="form-control phone" placeholder="Your Phone Number">
                        </div>

                        <!-- Form Input -->
                        <div id="input-subject" class="col-lg-6">
                            <input type="text" name="subject" class="form-control subject" placeholder="Subject">
                        </div>

                        <!-- Form Textarea -->
                        <div id="input-message" class="col-lg-12">
                            <textarea class="form-control message" name="message" rows="6" placeholder="Your Message*" required></textarea>
                        </div>

                        <!-- Form Button -->
                        <div class="col-lg-12 form-btn mt-15">
                            <button type="submit" class="btn btn-md btn-primary black-hover submit">Send Message</button>
                        </div>

                        <!-- Form Message -->
                        <div class="col-lg-12 contact-form-msg text-center">
                            <div class="sending-msg"><span class="loading"></span></div>
                        </div>

                    </form>

                </div>
            </div><!-- END CONTACT FORM -->

            <!-- CONTACT INFO -->
            <div class="col-lg-4 col-xl-4">
                <div class="contact-info-box mb-40">

                    <!-- Title -->
                    <h5 class="h5-lg darkblue-color">Contact Information</h5>

                    <!-- Text -->
                    <p class="p-md grey-color">Reach out to us through any of the following channels.</p>

                    <!-- Location -->
                    <div class="contact-box mb-30">
                        <h6 class="h6-sm darkblue-color"><i class="fas fa-map-marker-alt primary-color"></i> Our Location</h6>
                        @if($settings && $settings->address)
                            <p class="p-sm grey-color">{{ $settings->address }}</p>
                        @else
                            <p class="p-sm grey-color">121 King Street, Melbourne, Victoria 3000 Australia</p>
                        @endif
                    </div>

                    <!-- Phone -->
                    <div class="contact-box mb-30">
                        <h6 class="h6-sm darkblue-color"><i class="fas fa-phone primary-color"></i> Phone Number</h6>
                        @if($settings && $settings->phone)
                            <p class="p-sm"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->phone) }}">{{ $settings->phone }}</a></p>
                        @else
                            <p class="p-sm"><a href="tel:+12987654321">+12 9 8765 4321</a></p>
                        @endif
                    </div>

                    <!-- Email -->
                    <div class="contact-box mb-30">
                        <h6 class="h6-sm darkblue-color"><i class="fas fa-envelope primary-color"></i> Email Address</h6>
                        @if($settings && $settings->email)
                            <p class="p-sm"><a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a></p>
                        @else
                            <p class="p-sm"><a href="mailto:hello@domain.com">hello@domain.com</a></p>
                        @endif
                    </div>

                    <!-- Working Hours -->
                    <div class="contact-box">
                        <h6 class="h6-sm darkblue-color"><i class="fas fa-clock primary-color"></i> Working Hours</h6>
                        @if($settings && $settings->working_hours)
                            @php
                                // Handle both old KeyValue format and new Repeater format
                                $workingHoursData = $settings->working_hours;
                                $isRepeaterFormat = isset($workingHoursData[0]) && is_array($workingHoursData[0]) && isset($workingHoursData[0]['day']);
                            @endphp
                            @if($isRepeaterFormat)
                                @foreach($workingHoursData as $item)
                                    <p class="p-sm grey-color">{{ $item['day'] ?? '' }}: {{ $item['hours'] ?? '' }}</p>
                                @endforeach
                            @else
                                @foreach($workingHoursData as $day => $hours)
                                    <p class="p-sm grey-color">{{ $day }}: {{ $hours }}</p>
                                @endforeach
                            @endif
                        @else
                            <p class="p-sm grey-color">Mon-Fri: 9:00AM - 6:30PM</p>
                            <p class="p-sm grey-color">Saturday: 8:30AM - 3:30PM</p>
                            <p class="p-sm grey-color">Sunday: Closed</p>
                        @endif
                    </div>

                    <!-- Social Links -->
                    @if($settings && $settings->social_links)
                    @php
                        // Handle both old KeyValue format and new Repeater format
                        $socialLinksData = $settings->social_links;
                        $isRepeaterFormat = isset($socialLinksData[0]) && is_array($socialLinksData[0]) && isset($socialLinksData[0]['platform']);
                        $socialLinks = [];
                        if ($isRepeaterFormat) {
                            foreach ($socialLinksData as $item) {
                                if (isset($item['platform']) && isset($item['url'])) {
                                    $socialLinks[$item['platform']] = $item['url'];
                                }
                            }
                        } else {
                            $socialLinks = $socialLinksData;
                        }
                    @endphp
                    <div class="contact-socials mt-30">
                        <h6 class="h6-sm darkblue-color">Follow Us</h6>
                        <ul class="foo-socials clearfix">
                            @isset($socialLinks['facebook'])
                                <li><a href="{{ $socialLinks['facebook'] }}" class="ico-facebook" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                            @endisset
                            @isset($socialLinks['twitter'])
                                <li><a href="{{ $socialLinks['twitter'] }}" class="ico-twitter" target="_blank"><i class="fab fa-twitter"></i></a></li>
                            @endisset
                            @isset($socialLinks['linkedin'])
                                <li><a href="{{ $socialLinks['linkedin'] }}" class="ico-linkedin" target="_blank"><i class="fab fa-linkedin-in"></i></a></li>
                            @endisset
                            @isset($socialLinks['instagram'])
                                <li><a href="{{ $socialLinks['instagram'] }}" class="ico-instagram" target="_blank"><i class="fab fa-instagram"></i></a></li>
                            @endisset
                        </ul>
                    </div>
                    @endif

                </div>
            </div><!-- END CONTACT INFO -->

        </div><!-- End row -->

    </div><!-- End container -->
</section><!-- END CONTACTS-1 -->

<!-- GOOGLE MAP -->
<section id="google-map" class="division">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <!-- Map Container -->
                <div id="map-container" class="map-container">
                    @if($settings && $settings->contact_map_embed)
                        {!! $settings->contact_map_embed !!}
                    @else
                        <!-- Google Map Embed -->
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.835434509374!2d144.9537353153169!3d-37.8173234420211!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad65d4c2b349649%3A0xb6899234e561443d!2s121%20King%20St%2C%20Melbourne%20VIC%203000%2C%20Australia!5e0!3m2!1sen!2sus!4v1635000000000!5m2!1sen!2sus"
                            width="100%"
                            height="450"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section><!-- END GOOGLE MAP -->

@endsection

@push('scripts')
<script src="{{ asset('js/contact-form.js') }}"></script>
@endpush