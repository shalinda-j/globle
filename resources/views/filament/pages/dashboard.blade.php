<x-filament-panels::page>
    <x-slot name="header">
        <div class="fi-page-header flex items-center justify-between">
            <div>
                <h1 class="fi-page-title text-2xl font-bold text-gray-900">
                    {{ $this->getHeading() }}
                </h1>
                @if($this->getSubheading())
                    <p class="fi-page-subtitle mt-1 text-gray-600">
                        {{ $this->getSubheading() }}
                    </p>
                @endif
            </div>
            <a href="{{ url('/') }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                </svg>
                View Website
            </a>
        </div>
    </x-slot>

    <!-- Stats Overview -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
        @php
            $newSubmissions = \App\Models\ContactSubmission::where('status', 'new')->count();
            $totalSubmissions = \App\Models\ContactSubmission::count();
            $newsletterCount = \App\Models\NewsletterSubscriber::where('status', 'active')->count();
            $stats = [
                ['label' => 'Countries', 'count' => \App\Models\Country::where('is_active', true)->count(), 'total' => \App\Models\Country::count(), 'color' => 'green', 'route' => 'filament.admin.resources.countries.index'],
                ['label' => 'Visas', 'count' => \App\Models\Visa::where('is_active', true)->count(), 'total' => \App\Models\Visa::count(), 'color' => 'blue', 'route' => 'filament.admin.resources.visas.index'],
                ['label' => 'Courses', 'count' => \App\Models\Course::where('is_active', true)->count(), 'total' => \App\Models\Course::count(), 'color' => 'amber', 'route' => 'filament.admin.resources.courses.index'],
                ['label' => 'Blog Posts', 'count' => \App\Models\Post::where('is_active', true)->count(), 'total' => \App\Models\Post::count(), 'color' => 'purple', 'route' => 'filament.admin.resources.posts.index'],
                ['label' => 'Enquiries', 'count' => $newSubmissions, 'total' => $totalSubmissions, 'color' => 'red', 'route' => 'filament.admin.resources.contact-submissions.index'],
                ['label' => 'Subscribers', 'count' => $newsletterCount, 'total' => $newsletterCount, 'color' => 'teal', 'route' => 'filament.admin.resources.newsletter-subscribers.index'],
            ];
        @endphp
        @foreach($stats as $stat)
            <a href="{{ route($stat['route']) }}" class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow p-4 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{ $stat['label'] }}</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stat['count'] }}</p>
                        <p class="text-xs text-gray-400">{{ $stat['total'] }} total</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-{{ $stat['color'] }}-100 flex items-center justify-center">
                        <span class="text-{{ $stat['color'] }}-600 font-bold text-sm">{{ round($stat['total'] > 0 ? ($stat['count'] / $stat['total']) * 100 : 0) }}%</span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>

    <!-- Frontend Management Sections -->
    <div class="mb-8">
        <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
            <svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
            Frontend Management
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Homepage Section -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-red-500 to-red-600 px-4 py-3">
                    <h3 class="text-white font-semibold flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        Homepage
                    </h3>
                </div>
                <div class="p-4 space-y-2">
                    <a href="{{ route('filament.admin.resources.hero-sections.index') }}" class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <span class="text-sm text-gray-700">Hero Section</span>
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                    <a href="{{ route('filament.admin.resources.services.index') }}" class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <span class="text-sm text-gray-700">Services Section</span>
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                    <a href="{{ route('filament.admin.resources.testimonials.index') }}" class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <span class="text-sm text-gray-700">Testimonials</span>
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                    <a href="{{ route('filament.admin.resources.partners.index') }}" class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <span class="text-sm text-gray-700">Partners/Brands</span>
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Countries & Visas -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-4 py-3">
                    <h3 class="text-white font-semibold flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Countries & Visas
                    </h3>
                </div>
                <div class="p-4 space-y-2">
                    <a href="{{ route('filament.admin.resources.countries.index') }}" class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <span class="text-sm text-gray-700">All Countries</span>
                        <span class="text-xs bg-blue-100 text-blue-600 px-2 py-1 rounded-full">{{ \App\Models\Country::count() }}</span>
                    </a>
                    <a href="{{ route('filament.admin.resources.countries.create') }}" class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-50 transition-colors text-blue-600">
                        <span class="text-sm font-medium">+ Add Country</span>
                    </a>
                    <a href="{{ route('filament.admin.resources.visas.index') }}" class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <span class="text-sm text-gray-700">All Visa Programs</span>
                        <span class="text-xs bg-blue-100 text-blue-600 px-2 py-1 rounded-full">{{ \App\Models\Visa::count() }}</span>
                    </a>
                    <a href="{{ route('filament.admin.resources.visas.create') }}" class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-50 transition-colors text-blue-600">
                        <span class="text-sm font-medium">+ Add Visa</span>
                    </a>
                </div>
            </div>

            <!-- Courses -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-amber-500 to-amber-600 px-4 py-3">
                    <h3 class="text-white font-semibold flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                        </svg>
                        Courses
                    </h3>
                </div>
                <div class="p-4 space-y-2">
                    <a href="{{ route('filament.admin.resources.courses.index') }}" class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <span class="text-sm text-gray-700">All Courses</span>
                        <span class="text-xs bg-amber-100 text-amber-600 px-2 py-1 rounded-full">{{ \App\Models\Course::count() }}</span>
                    </a>
                    <a href="{{ route('filament.admin.resources.courses.create') }}" class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-50 transition-colors text-amber-600">
                        <span class="text-sm font-medium">+ Add Course</span>
                    </a>
                    <div class="border-t border-gray-100 mt-2 pt-2">
                        <p class="text-xs text-gray-500 mb-2">Quick Stats:</p>
                        <p class="text-xs text-gray-600">Total Fee Value: ${{ \App\Models\Course::sum('fee') }}</p>
                    </div>
                </div>
            </div>

            <!-- Blog -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-500 to-purple-600 px-4 py-3">
                    <h3 class="text-white font-semibold flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                        </svg>
                        Blog
                    </h3>
                </div>
                <div class="p-4 space-y-2">
                    <a href="{{ route('filament.admin.resources.posts.index') }}" class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <span class="text-sm text-gray-700">All Posts</span>
                        <span class="text-xs bg-purple-100 text-purple-600 px-2 py-1 rounded-full">{{ \App\Models\Post::count() }}</span>
                    </a>
                    <a href="{{ route('filament.admin.resources.posts.create') }}" class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-50 transition-colors text-purple-600">
                        <span class="text-sm font-medium">+ Write New Post</span>
                    </a>
                    <a href="{{ route('filament.admin.resources.categories.index') }}" class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <span class="text-sm text-gray-700">Categories</span>
                        <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">{{ \App\Models\Category::count() }}</span>
                    </a>
                    <a href="{{ route('filament.admin.resources.tags.index') }}" class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <span class="text-sm text-gray-700">Tags</span>
                        <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">{{ \App\Models\Tag::count() }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Secondary Management -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Navigation & Settings -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Settings & Navigation
            </h3>
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('filament.admin.pages.site-settings') }}" class="flex items-center p-3 rounded-lg border border-gray-200 hover:border-red-300 hover:bg-red-50 transition-colors">
                    <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Site Settings</p>
                        <p class="text-xs text-gray-500">Logo, colors, contact</p>
                    </div>
                </a>
                <a href="{{ route('filament.admin.resources.menu-items.index') }}" class="flex items-center p-3 rounded-lg border border-gray-200 hover:border-blue-300 hover:bg-blue-50 transition-colors">
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Menu Items</p>
                        <p class="text-xs text-gray-500">Navigation menu</p>
                    </div>
                </a>
                <a href="{{ route('filament.admin.resources.footer-links.index') }}" class="flex items-center p-3 rounded-lg border border-gray-200 hover:border-green-300 hover:bg-green-50 transition-colors">
                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Footer Links</p>
                        <p class="text-xs text-gray-500">Footer navigation</p>
                    </div>
                </a>
                <a href="{{ route('filament.admin.resources.faqs.index') }}" class="flex items-center p-3 rounded-lg border border-gray-200 hover:border-purple-300 hover:bg-purple-50 transition-colors">
                    <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">FAQs</p>
                        <p class="text-xs text-gray-500">{{ \App\Models\Faq::count() }} questions</p>
                    </div>
                </a>
            </div>
        </div>

        <!-- Contact Submissions -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    Contact Submissions
                </h3>
                <div class="flex items-center gap-3">
                    @php
                        $newCount = \App\Models\ContactSubmission::where('status', 'new')->count();
                    @endphp
                    @if($newCount > 0)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            {{ $newCount }} new
                        </span>
                    @endif
                    <a href="{{ route('filament.admin.resources.contact-submissions.index') }}" class="text-sm text-red-600 hover:text-red-700 font-medium">View All</a>
                </div>
            </div>
            @php
                $submissions = \App\Models\ContactSubmission::orderBy('created_at', 'desc')->take(5)->get();
            @endphp
            @if($submissions->count() > 0)
                <div class="space-y-3">
                    @foreach($submissions as $submission)
                        <a href="{{ route('filament.admin.resources.contact-submissions.view', $submission->id) }}" class="flex items-center justify-between p-3 rounded-lg bg-gray-50 hover:bg-gray-100 transition-colors">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-red-500 to-red-600 flex items-center justify-center mr-3">
                                    <span class="text-xs font-bold text-white">{{ strtoupper(substr($submission->name, 0, 1)) }}</span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $submission->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $submission->email }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                @if($submission->visa_type)
                                    <span class="hidden sm:inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-200 text-gray-700">
                                        {{ $submission->visa_type }}
                                    </span>
                                @endif
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{
                                    $submission->status === 'new' ? 'bg-red-100 text-red-700' :
                                    ($submission->status === 'read' ? 'bg-yellow-100 text-yellow-700' :
                                    'bg-green-100 text-green-700')
                                }}">
                                    {{ ucfirst($submission->status) }}
                                </span>
                                <span class="text-xs text-gray-400 whitespace-nowrap">{{ $submission->created_at->diffForHumans() }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-500">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                    <p class="text-sm">No contact submissions yet</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Countries -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Countries</h3>
            @php
                $recentCountries = \App\Models\Country::withCount('visas')->orderBy('updated_at', 'desc')->take(5)->get();
            @endphp
            <div class="space-y-3">
                @foreach($recentCountries as $country)
                    <a href="{{ route('filament.admin.resources.countries.edit', $country->id) }}" class="flex items-center justify-between py-2 px-3 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="flex items-center">
                            @if($country->flag_image)
                                <img src="{{ asset($country->flag_image) }}" alt="{{ $country->name }}" class="w-8 h-8 rounded-full object-cover">
                            @else
                                <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center">
                                    <span class="text-xs font-medium">{{ strtoupper(substr($country->name, 0, 2)) }}</span>
                                </div>
                            @endif
                            <div class="ml-3">
                                <span class="text-sm font-medium text-gray-900">{{ $country->name }}</span>
                                <span class="block text-xs text-gray-500">{{ $country->visas_count }} visa programs</span>
                            </div>
                        </div>
                        <span class="text-xs {{ $country->is_active ? 'text-green-600' : 'text-red-600' }}">{{ $country->is_active ? 'Active' : 'Inactive' }}</span>
                    </a>
                @endforeach
                @if($recentCountries->isEmpty())
                    <p class="text-gray-500 text-sm text-center py-4">No countries yet</p>
                @endif
            </div>
        </div>

        <!-- Recent Blog Posts -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Blog Posts</h3>
            @php
                $recentPosts = \App\Models\Post::with('category')->orderBy('updated_at', 'desc')->take(5)->get();
            @endphp
            <div class="space-y-3">
                @foreach($recentPosts as $post)
                    <a href="{{ route('filament.admin.resources.posts.edit', $post->id) }}" class="flex items-center justify-between py-2 px-3 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="flex items-center">
                            @if($post->image)
                                <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" class="w-8 h-8 rounded object-cover">
                            @else
                                <div class="w-8 h-8 rounded bg-gray-200 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                                    </svg>
                                </div>
                            @endif
                            <div class="ml-3">
                                <span class="text-sm font-medium text-gray-900">{{ Str::limit($post->title, 30) }}</span>
                                @if($post->category)
                                    <span class="block text-xs text-gray-500">{{ $post->category->name }}</span>
                                @endif
                            </div>
                        </div>
                        <span class="text-xs {{ $post->is_active ? 'text-green-600' : 'text-red-600' }}">
                            {{ $post->is_active ? 'Published' : 'Draft' }}
                        </span>
                    </a>
                @endforeach
                @if($recentPosts->isEmpty())
                    <p class="text-gray-500 text-sm text-center py-4">No posts yet</p>
                @endif
            </div>
        </div>
    </div>
</x-filament-panels::page>