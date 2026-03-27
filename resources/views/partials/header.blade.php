@php
    $settings = \App\Models\SiteSetting::current();
    $menuItems = \App\Models\MenuItem::active()->root()->ordered()->with('children')->get();
@endphp

<!-- HEADER -->
<header id="header-2" class="header white-menu">
    <div class="header-wrapper">

        <!-- MOBILE HEADER -->
        <div class="wsmobileheader clearfix">
            <a id="wsnavtoggle" class="wsanimated-arrow"><span></span></a>
            <span class="smllogo">
                <img src="{{ $settings && $settings->logo ? asset('storage/' . $settings->logo) : asset('images/logo-black.png') }}" width="200" height="50" alt="mobile-logo"/>
            </span>
            @if($settings && $settings->phone)
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->phone) }}" class="callusbtn"><i class="fas fa-phone"></i></a>
            @endif
        </div>

        <!-- HEADER STRIP -->
        <div class="headtoppart bg-white clearfix">
            <div class="headerwp clearfix">

                <!-- Information -->
                <div class="headertopleft">
                    <div class="header-info clearfix">
                        @if($settings && $settings->address)
                            <span class="txt-400"><i class="fas fa-map-marker-alt"></i>{{ $settings->address }}</span>
                        @endif
                    </div>
                </div>

                <!-- Contacts -->
                <div class="headertopright header-contacts">
                    @if($settings && $settings->phone)
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->phone) }}" class="callusbtn txt-400">
                            <i class="fas fa-phone"></i>{{ $settings->phone }}
                        </a>
                    @endif
                    @if($settings && $settings->email)
                        <a href="mailto:{{ $settings->email }}" class="txt-400">
                            <i class="far fa-envelope-open"></i>{{ $settings->email }}
                        </a>
                    @endif
                </div>

            </div>
        </div><!-- END HEADER STRIP -->

        <!-- NAVIGATION MENU -->
        <div class="wsmainfull menu clearfix">
            <div class="wsmainwp clearfix">

                <!-- LOGO IMAGE -->
                <div class="desktoplogo">
                    <a href="{{ url('/') }}" class="logo-black">
                        <img src="{{ $settings && $settings->logo ? asset('storage/' . $settings->logo) : asset('images/logo-black.png') }}" width="180" height="45" alt="header-logo">
                    </a>
                </div>
                <div class="desktoplogo">
                    <a href="{{ url('/') }}" class="logo-white">
                        <img src="{{ $settings && ($settings->header_logo_white ?? $settings->logo_white) ? asset('storage/' . ($settings->header_logo_white ?? $settings->logo_white)) : asset('images/logo-white.png') }}" width="180" height="45" alt="header-logo">
                    </a>
                </div>

                <!-- MAIN MENU -->
                <nav class="wsmenu clearfix blue-header">
                    <ul class="wsmenu-list">

                        @foreach($menuItems as $item)
                            @if($item->children->count() > 0)
                                <!-- DROPDOWN MENU -->
                                <li aria-haspopup="true">
                                    <a href="{{ $item->url && !str_starts_with($item->url, 'http') ? url($item->url) : ($item->url ?: '#') }}">{{ $item->label }} <span class="wsarrow"></span></a>
                                    <ul class="sub-menu">
                                        @foreach($item->children as $child)
                                            <li aria-haspopup="true">
                                                <a href="{{ $child->url && !str_starts_with($child->url, 'http') ? url($child->url) : ($child->url ?: '#') }}">{{ $child->label }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                            @else
                                <!-- SIMPLE NAVIGATION LINK -->
                                <li class="nl-simple" aria-haspopup="true">
                                    <a href="{{ $item->url && !str_starts_with($item->url, 'http') ? url($item->url) : ($item->url ?: '#') }}">{{ $item->label }}</a>
                                </li>
                            @endif
                        @endforeach

                        <!-- SEARCH ICON -->
                        <li class="nl-simple" aria-haspopup="true">
                            <a href="{{ route('search') }}" title="Search" style="padding: 0 10px;">
                                <i class="fas fa-search" style="font-size:15px;"></i>
                            </a>
                        </li>

                        <!-- CONTACT BUTTON -->
                        <li class="nl-simple" aria-haspopup="true">
                            <a href="{{ $settings->header_cta_link ?? route('contact') }}" class="header-btn btn-primary tra-black-hover last-link">{{ $settings->header_cta_text ?? "Get Started" }}</a>
                        </li>

                    </ul>
                </nav><!-- END MAIN MENU -->

            </div>
        </div><!-- END NAVIGATION MENU -->

    </div><!-- End header-wrapper -->
</header><!-- END HEADER -->