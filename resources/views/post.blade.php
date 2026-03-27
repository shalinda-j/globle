@extends('layouts.app')

@section('title', $post->title . ' — ' . ($settings->site_name ?? 'Jayalath Global'))

@section('content')

<!-- BREADCRUMB -->
<div id="breadcrumb" class="bg-darkblue division">
    <div class="container">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb white-color">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">[ Home ]</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('blog') }}">Blog</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $post->title }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div><!-- END BREADCRUMB -->

<!-- SINGLE POST -->
<section id="single-post" class="wide-70 blog-section division">
    <div class="container">
        <div class="row">

            <!-- POST CONTENT -->
            <div class="col-lg-8">
                <article class="single-post">

                    <!-- POST IMAGE -->
                    @if($post->image)
                    <div class="blog-post-img mb-40">
                        <img class="img-fluid" src="{{ asset($post->image) }}" alt="{{ $post->title }}" />
                    </div>
                    @endif

                    <!-- POST DATA -->
                    <div class="blog-post-meta grey-color mb-20">
                        <span><i class="far fa-calendar-alt"></i> {{ $post->published_at ? $post->published_at->format('F j, Y') : 'N/A' }}</span>
                        <span class="ml-20"><i class="far fa-user"></i> {{ $post->author ?? 'Admin' }}</span>
                        @if($post->category)
                            <span class="ml-20"><i class="far fa-folder"></i> <a href="{{ route('blog', ['category' => $post->category->id]) }}">{{ $post->category->name }}</a></span>
                        @endif
                    </div>

                    <!-- POST TITLE -->
                    <h2 class="h2-md darkblue-color mb-30">{{ $post->title }}</h2>

                    <!-- POST CONTENT -->
                    <div class="post-content grey-color">
                        {!! $post->content !!}
                    </div>

                    <!-- POST TAGS -->
                    @if($post->tags->count() > 0)
                    <div class="post-tags mt-40">
                        <span class="h5-sm darkblue-color">Tags: </span>
                        @foreach($post->tags as $tag)
                            <a href="{{ route('blog', ['tag' => $tag->id]) }}" class="tag-link">{{ $tag->name }}</a>
                        @endforeach
                    </div>
                    @endif

                    <!-- POST SHARE -->
                    <div class="post-share mt-30">
                        <span class="h5-sm darkblue-color">Share: </span>
                        <ul class="share-links clearfix">
                            <li><a href="#" class="share-facebook"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="#" class="share-twitter"><i class="fab fa-twitter"></i></a></li>
                            <li><a href="#" class="share-linkedin"><i class="fab fa-linkedin-in"></i></a></li>
                        </ul>
                    </div>

                </article><!-- END SINGLE POST -->

                <!-- AUTHOR BIO -->
                <div class="author-bio mt-50 p-30 bg-lightgrey">
                    <div class="d-flex align-items-center">
                        <div class="author-avatar mr-20">
                            <img src="{{ asset('images/avatar.jpg') }}" alt="author" class="rounded-circle" style="width: 80px; height: 80px;" />
                        </div>
                        <div class="author-info">
                            <h5 class="h5-sm darkblue-color">{{ $post->author ?? 'Admin' }}</h5>
                            <p class="grey-color">An experienced immigration consultant sharing insights and tips for successful immigration journeys.</p>
                        </div>
                    </div>
                </div>

                <!-- RELATED POSTS -->
                @if($relatedPosts->count() > 0)
                <div class="related-posts mt-50">
                    <h4 class="h4-md darkblue-color mb-30">Related Posts</h4>
                    <div class="row">
                        @foreach($relatedPosts as $relatedPost)
                        <div class="col-md-4">
                            <div class="blog-post">
                                <div class="blog-post-img">
                                    <a href="{{ route('blog.show', $relatedPost->slug) }}">
                                        @if($relatedPost->image)
                                            <img class="img-fluid" src="{{ asset($relatedPost->image) }}" alt="{{ $relatedPost->title }}" />
                                        @else
                                            <img class="img-fluid" src="{{ asset('images/blog/post-1-img.jpg') }}" alt="{{ $relatedPost->title }}" />
                                        @endif
                                    </a>
                                </div>
                                <div class="blog-post-txt">
                                    <h5 class="h5-sm darkblue-color">
                                        <a href="{{ route('blog.show', $relatedPost->slug) }}">{{ Str::limit($relatedPost->title, 40) }}</a>
                                    </h5>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

            </div><!-- END POST CONTENT -->

            <!-- SIDEBAR -->
            <div class="col-lg-4">
                <aside id="sidebar" class="sidebar">

                    <!-- SIDEBAR CATEGORIES -->
                    <div class="blog-categories sidebar-div mb-50">
                        <h5 class="h5-lg">Categories:</h5>
                        <ul class="blog-category-list clearfix">
                            @php
                                $categories = \App\Models\Category::withCount('posts')->get();
                            @endphp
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
                    @php
                        $latestPosts = \App\Models\Post::where('is_active', true)
                            ->whereNotNull('published_at')
                            ->where('id', '!=', $post->id)
                            ->orderBy('published_at', 'desc')
                            ->take(3)
                            ->get();
                    @endphp
                    @if($latestPosts->count() > 0)
                    <div class="sidebar-posts sidebar-div mb-50">
                        <h5 class="h5-lg">Latest Posts:</h5>
                        <ul class="latest-news">
                            @foreach($latestPosts as $latestPost)
                            <li class="clearfix d-flex align-items-center">
                                @if($latestPost->image)
                                <img class="img-fluid" src="{{ asset($latestPost->image) }}" alt="{{ $latestPost->title }}" />
                                @endif
                                <div class="post-summary">
                                    <a href="{{ route('blog.show', $latestPost->slug) }}">{{ Str::limit($latestPost->title, 40) }}</a>
                                    <p>{{ $latestPost->published_at ? $latestPost->published_at->format('M d, Y') : '' }}</p>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <!-- SIDEBAR COUNTRIES -->
                    <div class="sidebar-countries sidebar-div mb-50">
                        <h5 class="h5-lg">Popular Countries:</h5>
                        <ul class="sidebar-country-list clearfix">
                            @php
                                $popularCountries = \App\Models\Country::where('is_active', true)
                                    ->orderBy('sort_order')
                                    ->take(3)
                                    ->get();
                            @endphp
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
</section><!-- END SINGLE POST -->

@endsection