@php
    $settings = \App\Models\SiteSetting::current();
    $footerLinks = \App\Models\FooterLink::ordered()->get()->groupBy('column');
@endphp

<!-- FOOTER -->
<footer id="footer-1" class="bg-blue-map wide-40 footer division">
    <div class="container white-color">

        <!-- FOOTER CONTENT -->
        <div class="row">

            <!-- FOOTER INFO -->
            <div class="col-xl-3">
                <div class="footer-info mb-40">
                    <!-- Footer Logo -->
                    <img src="{{ $settings && ($settings->logo_white ?? $settings->logo) ? asset('storage/' . ($settings->logo_white ?? $settings->logo)) : asset('images/logo-white.png') }}" width="210" height="50" alt="footer-logo">

                    <!-- Text -->
                    <p class="p-sm mt-25">{{ $settings->footer_about ?? ($settings->site_name ?? 'ImmiEx') . ' - Professional immigration and visa consulting services. We help you achieve your dreams of living and working abroad.' }}</p>
                </div>
            </div>

            <!-- FOOTER CONTACTS -->
            <div class="col-lg-4 col-xl-3">
                <div class="footer-box mb-40">
                    <!-- Title -->
                    <h5 class="h5-md">Contact Details</h5>

                    @if($settings)
                        <!-- Address -->
                        @if($settings->address)
                            <p class="p-sm">{{ $settings->address }}</p>
                        @endif

                        <!-- Phone -->
                        @if($settings->phone)
                            <p class="p-sm mt-20">Phone: {{ $settings->phone }}</p>
                        @endif

                        <!-- Email -->
                        @if($settings->email)
                            <p class="p-sm foo-email">Email: <a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a></p>
                        @endif

                        <!-- Working Hours -->
                        @if($settings->working_hours)
                            @php
                                // Handle both old KeyValue format and new Repeater format
                                $workingHoursData = $settings->working_hours;
                                $isRepeaterFormat = isset($workingHoursData[0]) && is_array($workingHoursData[0]) && isset($workingHoursData[0]['day']);
                            @endphp
                            @if($isRepeaterFormat)
                                @foreach($workingHoursData as $item)
                                    <p class="p-sm {{ $loop->first ? 'mt-20' : '' }}">{{ $item['day'] ?? '' }}: {{ $item['hours'] ?? '' }}</p>
                                @endforeach
                            @else
                                @foreach($workingHoursData as $day => $hours)
                                    <p class="p-sm {{ $loop->first ? 'mt-20' : '' }}">{{ $day }}: {{ $hours }}</p>
                                @endforeach
                            @endif
                        @else
                            <p class="p-sm mt-20">Mon-Fri: 9:00AM - 6:30PM</p>
                            <p class="p-sm">Saturday: 8:30AM - 3:30PM</p>
                            <p class="p-sm">Sunday: Closed</p>
                        @endif
                    @endif
                </div>
            </div>

            <!-- FOOTER LINKS -->
            <div class="col-lg-3 col-xl-3">
                <div class="footer-links mb-40">
                    <!-- Title -->
                    <h5 class="h5-md">Useful Links</h5>

                    <!-- Footer Links -->
                    <ul class="foo-links clearfix">
                        @isset($footerLinks['useful_links'])
                            @foreach($footerLinks['useful_links'] as $link)
                                <li><a href="{{ $link->url && !str_starts_with($link->url, 'http') && !str_starts_with($link->url, 'mailto:') && !str_starts_with($link->url, 'tel:') ? url($link->url) : $link->url }}">{{ $link->label }}</a></li>
                            @endforeach
                        @else
                            <li><a href="{{ route('about') }}">About {{ $settings->site_name ?? 'Us' }}</a></li>
                            <li><a href="{{ route('home') }}#services">Visa Information</a></li>
                            <li><a href="{{ route('home') }}#faqs">Immigration FAQ</a></li>
                            <li><a href="{{ route('home') }}#services">Immigration Assistance</a></li>
                            <li><a href="{{ route('home') }}#testimonials">Testimonials</a></li>
                            <li><a href="{{ route('contact') }}">Contact Us</a></li>
                            <li><a href="#">Terms and Conditions</a></li>
                        @endisset
                    </ul>
                </div>
            </div>

            <!-- FOOTER NEWSLETTER FORM -->
            <div class="col-lg-5 col-xl-3">
                <div class="footer-form mb-20">
                    <!-- Title -->
                    <h5 class="h5-md">{{ $settings->footer_newsletter_title ?? 'Stay Informed' }}</h5>

                    <!-- Text -->
                    <p class="p-sm">{{ $settings->footer_newsletter_subtitle ?? 'Subscribe to our newsletters to get the latest news and updates' }}</p>

                    <!-- Newsletter Form Input -->
                    <form class="newsletter-form" action="{{ route('newsletter.subscribe') }}" method="POST">
                        @csrf

                        <div class="input-group">
                            <input type="email" class="form-control" name="email" placeholder="Your email address" required>
                            <span class="input-group-btn">
                                <button type="submit" class="btn btn-primary tra-white-hover">Subscribe</button>
                            </span>
                        </div>

                        <!-- Newsletter Form Notification -->
                        <div class="form-notification"></div>
                    </form>
                </div>
            </div>

        </div><!-- END FOOTER CONTENT -->

        <!-- BOTTOM FOOTER -->
        <div class="bottom-footer">
            <div class="row d-flex align-items-center">

                <!-- FOOTER COPYRIGHT -->
                <div class="col-lg-6">
                    <p class="footer-copyright">{{ $settings->footer_copyright ?? '© ' . date('Y') . ' ' . ($settings->site_name ?? 'Jayalath Global Workforce') . '. All Rights Reserved.' }}</p>
                </div>

                <!-- FOOTER SOCIALS LINKS -->
                <div class="col-lg-6 text-right">
                    <ul class="foo-socials text-center clearfix">
                        @if($settings && $settings->social_links)
                            @php
                                // Handle both old KeyValue format and new Repeater format
                                $socialLinksData = $settings->social_links;
                                $isRepeaterFormat = isset($socialLinksData[0]) && is_array($socialLinksData[0]) && isset($socialLinksData[0]['platform']);

                                // Convert to unified format for easier rendering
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
                            @isset($socialLinks['facebook'])
                                <li><a href="{{ $socialLinks['facebook'] }}" class="ico-facebook" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                            @endisset
                            @isset($socialLinks['twitter'])
                                <li><a href="{{ $socialLinks['twitter'] }}" class="ico-twitter" target="_blank"><i class="fab fa-twitter"></i></a></li>
                            @endisset
                            @isset($socialLinks['google'])
                                <li><a href="{{ $socialLinks['google'] }}" class="ico-google-plus" target="_blank"><i class="fab fa-google-plus-g"></i></a></li>
                            @endisset
                            @isset($socialLinks['linkedin'])
                                <li><a href="{{ $socialLinks['linkedin'] }}" class="ico-linkedin" target="_blank"><i class="fab fa-linkedin-in"></i></a></li>
                            @endisset
                            @isset($socialLinks['instagram'])
                                <li><a href="{{ $socialLinks['instagram'] }}" class="ico-instagram" target="_blank"><i class="fab fa-instagram"></i></a></li>
                            @endisset
                            @isset($socialLinks['youtube'])
                                <li><a href="{{ $socialLinks['youtube'] }}" class="ico-youtube" target="_blank"><i class="fab fa-youtube"></i></a></li>
                            @endisset
                            @isset($socialLinks['tiktok'])
                                <li><a href="{{ $socialLinks['tiktok'] }}" class="ico-tiktok" target="_blank"><i class="fab fa-tiktok"></i></a></li>
                            @endisset
                            @isset($socialLinks['whatsapp'])
                                <li><a href="{{ $socialLinks['whatsapp'] }}" class="ico-whatsapp" target="_blank"><i class="fab fa-whatsapp"></i></a></li>
                            @endisset
                        @else
                            <li><a href="#" class="ico-facebook"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="#" class="ico-twitter"><i class="fab fa-twitter"></i></a></li>
                            <li><a href="#" class="ico-google-plus"><i class="fab fa-google-plus-g"></i></a></li>
                            <li><a href="#" class="ico-tumblr"><i class="fab fa-tumblr"></i></a></li>
                        @endif
                    </ul>
                </div>

            </div>
        </div><!-- END BOTTOM FOOTER -->

    </div><!-- End container -->
</footer><!-- END FOOTER -->