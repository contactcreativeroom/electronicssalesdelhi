@extends('front.layouts.app')

@section('content')

<main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{route('home')}}" rel="nofollow">Home</a>
                    <span></span> Blog
                    <span></span> {{$blog->category_name}}
                </div>
            </div>
        </div>
        <section class="mt-50 mb-50">
            <div class="container custom">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="single-page pr-30">
                            <div class="single-header style-2">
                                <h1 class="mb-30">{{$blog->title}}</h1>
                                <div class="single-header-meta">
                                    <div class="entry-meta meta-1 font-xs mt-15 mb-15">
                                        <span class="post-by">By <a href="#">Admin</a></span>
                                        <span class="post-on has-dot">{{$blog->created_at?->format(Helper::universalDateFormat()) ?? ''}}</span>
                                    </div>
                                </div>
                            </div>
                            <figure class="single-thumbnail">
                                <img src="{{ asset('storage/blogs/') }}/{{$blog->id}}/{{$blog->image}}" alt="">
                            </figure>
                            <div class="single-content">
                                {!!$blog->description!!}
                            </div>

                            <!-- <div class="entry-bottom mt-50 mb-30 wow fadeIn  animated" style="visibility: visible; animation-name: fadeIn;">
                                <div class="tags w-50 w-sm-100">
                                    <a href="#" rel="tag" class="hover-up btn btn-sm btn-rounded mr-10">deer</a>
                                    <a href="#" rel="tag" class="hover-up btn btn-sm btn-rounded mr-10">nature</a>
                                    <a href="#" rel="tag" class="hover-up btn btn-sm btn-rounded mr-10">conserve</a>
                                </div>
                                <div class="social-icons single-share">
                                    <ul class="text-grey-5 d-inline-block">
                                        <li><strong class="mr-10">Share this:</strong></li>
                                        <li class="social-facebook"><a href="#"><img src="assets/imgs/theme/icons/icon-facebook.svg" alt=""></a></li>
                                        <li class="social-twitter"> <a href="#"><img src="assets/imgs/theme/icons/icon-twitter.svg" alt=""></a></li>
                                        <li class="social-instagram"><a href="#"><img src="assets/imgs/theme/icons/icon-instagram.svg" alt=""></a></li>
                                        <li class="social-linkedin"><a href="#"><img src="assets/imgs/theme/icons/icon-pinterest.svg" alt=""></a></li>
                                    </ul>
                                </div>
                            </div> -->
                            
                            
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