@extends('front.layouts.app')

@section('content')

<main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{route('home')}}" rel="nofollow">Home</a>
                    <span></span> Blog
                    <span></span> Technology
                </div>
            </div>
        </div>
        <section class="mt-50 mb-50">
            <div class="container custom">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="single-header mb-50">
                            <h1 class="font-xxl text-brand">Our Blog</h1>
                            <div class="entry-meta meta-1 font-xs mt-15 mb-15">
                                <span class="post-by">{{$categoryCount}} {{$categoryCount > 1 ? 'Categories' : 'Category'}}</span>
                                <span class="post-on has-dot">{{$count}} {{$count > 1 ? 'Articles' : 'Article'}}</span>
                            </div>
                        </div>
                        <div class="loop-grid loop-list pr-30">
                            
                            @foreach($blogs as $blog)
                            <article class="wow fadeIn animated hover-up mb-30">
                                <div class="post-thumb" style="background-image: url({{ asset('storage/blogs/') }}/{{$blog->id}}/{{$blog->image}});">
                                    <div class="entry-meta">
                                        <a class="entry-meta meta-2" href="{{route('blog', $blog->slug)}}">{{$blog->category_name}}</a>
                                    </div>
                                </div>
                                <div class="entry-content-2">
                                    <h3 class="post-title mb-15">
                                        <a href="{{route('blog', $blog->slug)}}">{{$blog->title}}</a></h3>
                                    <p class="post-exerpt mb-30">{{$blog->short_description}}</p>
                                    <div class="entry-meta meta-1 font-xs color-grey mt-10 pb-10">
                                        <div>
                                            <span class="post-on"> <i class="fi-rs-clock"></i> {{$blog->created_at?->format(Helper::universalDateFormat()) ?? ''}}</span>
                                            <!-- <span class="hit-count has-dot">126k Views</span> -->
                                        </div>
                                        <a href="{{route('blog', $blog->slug)}}" class="text-brand">Read more <i class="fi-rs-arrow-right"></i></a>
                                    </div>
                                </div>
                            </article>
                            @endforeach

                        </div>
                        <!--post-grid-->
                        <div class="pagination-area mt-15 mb-sm-5 mb-lg-0">
                            {!! $blogs->withQueryString()->links() !!}
                        </div>

                    </div>
                    <div class="col-lg-3 primary-sidebar sticky-sidebar">
                        <div class="widget-area">
                            
                            <!--Widget categories-->
                            <div class="sidebar-widget widget_categories mb-40">
                                <div class="widget-header position-relative mb-20 pb-10">
                                    <h5 class="widget-title">Categories</h5>
                                </div>
                                <div class="post-block-list post-module-1 post-module-5">
                                    <ul>
                                        @foreach($categories as $category)
                                        <li class="cat-item cat-item-2"><a>{{$category->name}}</a> ({{count($category->blogs)}})</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                           
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

        
@endsection