@extends('layouts.app')

@section('title', 'Blog — ' . ($settings->site_name ?? 'Jayalath Global'))

@section('content')

<!-- BREADCRUMB -->
<div id="breadcrumb" class="bg-darkblue division">
    <div class="container">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb white-color">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">[ Home ]</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Blog</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div><!-- END BREADCRUMB -->

<!-- BLOG LISTING -->
<section id="blog-listing" class="wide-70 blog-section division">
    <div class="container">
        <div class="row">

            <!-- BLOG POSTS -->
            <div class="col-lg-8">
                <div class="row">

                    @if($posts->count() > 0)
                        @foreach($posts as $post)
                        <div class="col-md-6">
                            <div class="blog-post mb-40">

                                <!-- BLOG POST IMAGE -->
                                <div class="blog-post-img">
                                    <a href="{{ route('blog.show', $post->slug) }}">
                                        @if($post->image)
                                            <img class="img-fluid" src="{{ asset($post->image) }}" alt="{{ $post->title }}" />
                                        @else
                                            <img class="img-fluid" src="{{ asset('images/blog/post-1-img.jpg') }}" alt="{{ $post->title }}" />
                                        @endif
                                    </a>
                                </div>

                                <!-- BLOG POST TEXT -->
                                <div class="blog-post-txt">
                                    <!-- Post Data -->
                                    <span class="grey-color">{{ $post->published_at ? $post->published_at->format('F j, Y') : 'N/A' }}</span>

                                    <!-- Post Title -->
                                    <h5 class="h5-lg darkblue-color">
                                        <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                                    </h5>

                                    <!-- Post Text -->
                                    <p class="grey-color">{{ $post->excerpt ?? Str::limit(strip_tags($post->content), 120) }}</p>
                                </div>

                            </div>
                        </div>
                        @endforeach

                        <!-- PAGINATION -->
                        <div class="col-md-12">
                            <div class="pages-paginate">
                                {{ $posts->links() }}
                            </div>
                        </div>
                    @else
                        <div class="col-md-12">
                            <p class="grey-color">No blog posts available at the moment.</p>
                        </div>
                    @endif

                </div><!-- End row -->
            </div><!-- END BLOG POSTS -->

            <!-- SIDEBAR -->
            <div class="col-lg-4">
                <aside id="sidebar" class="sidebar">

                    <!-- SIDEBAR CATEGORIES -->
                    <div class="blog-categories sidebar-div mb-50">
                        <!-- Title -->
                        <h5 class="h5-lg">Categories:</h5>
                        <!-- List -->
                        <ul class="blog-category-list clearfix">
                            @foreach($categories as $category)
                            <li>
                                <a href="{{ route('blog', ['category' => $category->id]) }}" class="txt-400">
                                    <i class="fas fa-angle-double-right primary-color"></i> {{ $category->name }}
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- SIDEBAR LATEST POSTS -->
                    @if($latestPosts->count() > 0)
                    <div class="sidebar-posts sidebar-div mb-50">
                        <!-- Title -->
                        <h5 class="h5-lg">Latest Posts:</h5>
                        <!-- Latest Posts -->
                        <ul class="latest-news">
                            @foreach($latestPosts as $latestPost)
                            <li class="clearfix d-flex align-items-center">
                                <!-- Image -->
                                @if($latestPost->image)
                                <img class="img-fluid" src="{{ asset($latestPost->image) }}" alt="{{ $latestPost->title }}" />
                                @endif
                                <!-- Text -->
                                <div class="post-summary">
                                    <a href="{{ route('blog.show', $latestPost->slug) }}">{{ Str::limit($latestPost->title, 40) }}</a>
                                    <p>{{ $latestPost->published_at ? $latestPost->published_at->format('M d, Y') : '' }}</p>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <!-- SIDEBAR TAGS -->
                    @if($tags->count() > 0)
                    <div class="sidebar-tags sidebar-div mb-50">
                        <!-- Title -->
                        <h5 class="h5-lg">Popular Tags:</h5>
                        <!-- Tags -->
                        <div class="tags-widget">
                            @foreach($tags as $tag)
                            <a href="{{ route('blog', ['tag' => $tag->id]) }}" class="tag-link">{{ $tag->name }}</a>
                            @endforeach
                        </div>
                    </div>
                    @endif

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

                </aside>
            </div><!-- END SIDEBAR -->

        </div><!-- End row -->
    </div><!-- End container -->
</section><!-- END BLOG LISTING -->

@endsection