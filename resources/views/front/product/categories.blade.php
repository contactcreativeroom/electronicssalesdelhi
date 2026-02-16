@extends('front.layouts.app')

@section('content')


<div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{route('home')}}" rel="nofollow">Home</a> {!! $breadCrumCategory !!}
                </div>
            </div>
        </div>
        <section class="mt-50 mb-50">
            <div class="container">
                @if($totalSubCat > 0  && $totalCategorie == 1 /*&& count($products) <= 0*/)
                <div class="row">
                    <div class="col-lg-12">
                        <div class="shop-product-fillter mb-4">
                            <div class="totall-product">
                                <p> We found <strong class="text-brand">{{ $totalSubCat }}</strong> sub-category for you!</p>
                            </div>
                        </div>
                        <div class="row product-grid-4">
                            @foreach($subcategoriesFilters as $subcategoriesFilter)
                                @foreach($subcategoriesFilter as $key => $categoriesFilter)
                            
                                <div class="col-lg-3 col-md-3 col-12 col-sm-6">
                                    <div class="product-cart-wrap mb-30" style=" min-height: 375px;">
                                        <div class="product-img-action-wrap">
                                            <div class="product-img product-img-zoom">
                                                <a href="{{route('categories',['categories='.$categoriesFilter['slug']])}}">
                                                    <img class="default-img" src="{{ $categoriesFilter['image']? asset('storage/categories/'.$categoriesFilter['id'].'/'.$categoriesFilter['image']) : asset('storage/categories/no-image.png')}}" alt="" style="height:250px; object-fit: contain;"></a>
                                            </div> 
                                        </div>
                                        <div class="product-content-wrap">
                                            <h5>
                                                <a href="{{route('categories',['categories='.$categoriesFilter['slug']])}}">{{$categoriesFilter['name']}}</a>
                                            </h5>                                             
                                        </div>
                                    </div>  
                                </div>
                                @endforeach
                            @endforeach
                        </div>
                    </div>
                </div>                
                    {{-- <hr> --}}
                @else 
                {{-- @endif --}}
                
                <div class="row flex-row-reverse">
                    <div class="col-lg-9">
                    <div class="shop-product-fillter mb-2">
                            <div class="totall-product">
                                
                            </div>
                            <div class="sort-by-product-area">
                                <!-- <div class="sort-by-cover mr-10">
                                    <div class="sort-by-product-wrap">
                                        <div class="sort-by">
                                            <span><i class="fi-rs-apps"></i>Show:</span>
                                        </div>
                                        <div class="sort-by-dropdown-wrap">
                                            <span> 50 <i class="fi-rs-angle-small-down"></i></span>
                                        </div>
                                    </div>
                                    <div class="sort-by-dropdown">
                                        <ul>
                                            <li><a class="active" href="#">50</a></li>
                                            <li><a href="#">100</a></li>
                                            <li><a href="#">150</a></li>
                                            <li><a href="#">200</a></li>
                                            <li><a href="#">All</a></li>
                                        </ul>
                                    </div>
                                </div> -->
                                @if(count($products) > 0)
                                <div class="sort-by-cover">
                                    <div class="sort-by-product-wrap">
                                        <div class="sort-by">
                                            <span><i class="fi-rs-apps-sort"></i>Sort by:</span>
                                        </div>
                                        <div class="sort-by-dropdown-wrap">
                                            <span id="sort-value"> Default <i class="fi-rs-angle-small-down"></i></span>
                                        </div>
                                    </div>
                                    <div class="sort-by-dropdown">
                                        <ul>
                                            <li><a class="sort active" data-value="default">Default</a></li>
                                            <li><a class="sort" data-value="latest">Published - New to Old</a></li>
                                            <li><a class="sort" data-value="oldest">Published - Old to New</a></li>
                                            <li><a class="sort" data-value="price-ascending">Price: Low to High</a></li>
                                            <li><a class="sort" data-value="price-descending">Price: High to Low</a></li>
                                        </ul>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                        
                        @include('front.product.products-list')

                    </div>
                    <div class="col-lg-3 primary-sidebar sticky-sidebar">
                        <div class="widget-category mb-30" id="filters">
                            
                            <h5 class="section-title style-1 mb-30 wow fadeIn animated">Filters</h5>


                            @if(count($categoriesFilters) > 0)
                            
                                <label class="fw-900 mt-15">Category</label>

                                <div class="custome-checkbox">
                                    @foreach($categoriesFilters as $key => $categoriesFilter)
                                        <input class="form-check-input category" type="checkbox" name="categories" id="category-{{$key}}" value="{{$categoriesFilter->slug}}">
                                        <label class="form-check-label" for="category-{{$key}}"><span>{{$categoriesFilter->name}}</span></label>
                                        <br>
                                    @endforeach
                                </div>
                            
                            @endif

                            @if(count($colorsFilters) > 0)
                                <label class="fw-900 mt-15">Color</label>
                                <ul class="list-filter color-filter">
                                    @foreach($colorsFilters as $colorsFilter)
                                        <li class="color" data-color="{{$colorsFilter->name}}"><a ><span class="product-color-red" style="background:{{$colorsFilter->code}}"></span></a></li>
                                    @endforeach
                                </ul>
                            @endif

                            @if(count($brandsFilters) > 0)
                                <label class="fw-900 mt-15">Brands</label>

                                <div class="custome-checkbox">
                                    @foreach($brandsFilters as $key => $brandsFilter)
                                        <input class="form-check-input brand" type="checkbox" name="brands" id="brand-{{$key}}" value="{{$brandsFilter->name}}">
                                        <label class="form-check-label" for="brand-{{$key}}"><span>{{$brandsFilter->name}}</span></label>
                                        <br>
                                    @endforeach
                                </div>
                            @endif

                        </div>

                        @if(!empty($priceRangeFilters['max']) && !empty($priceRangeFilters['min']))
                        <!-- Fillter By Price -->
                        <div class="sidebar-widget price_range range mb-30">
                            <div class="widget-header position-relative mb-20 pb-10">
                                <h5 class="widget-title mb-10">Price Range</h5>
                                <div class="bt-1 border-color-1"></div>
                            </div>
                            
                            <div class="price-filter">
                                <div class="price-filter-inner">
                                    <div id="slider-range" data-min="{{$priceRangeFilters['min']}}" data-min-selected="{{(isset($_GET['minprice']) && $priceRangeFilters['min'] < $_GET['minprice']) ? $_GET['minprice'] : $priceRangeFilters['min']}}" data-max="{{$priceRangeFilters['max']}}" data-max-selected="{{(isset($_GET['maxprice']) && $priceRangeFilters['max'] > $_GET['maxprice']) ? $_GET['maxprice'] : $priceRangeFilters['max']}}" ></div>
                                    <div class="price_slider_amount">
                                        <div class="label-input">
                                            <span>Range:</span><input type="text" id="amount" name="price" placeholder="Add Your Price" />
                                            <input type="hidden" id="min-amount" value="{{isset($_GET['minprice']) ? $_GET['minprice'] : '' }}" />
                                            <input type="hidden" id="max-amount" value="{{isset($_GET['maxprice']) ? $_GET['maxprice'] : '' }}" />
                                        </div>
                                    </div>
                                </div>
                                <a class="btn btn-sm btn-default" id="set-price-range"><i class="fi-rs-filter mr-5"></i> Set Range</a>
                            </div>
                            
                            
                            <!-- <a href="#" class="btn btn-sm btn-default"><i class="fi-rs-filter mr-5"></i> Fillter</a> -->
                        </div>
                        @endif

                        <!-- Product sidebar Widget -->
                        <!-- <div class="sidebar-widget product-sidebar  mb-30 p-30 bg-grey border-radius-10">
                            <div class="widget-header position-relative mb-20 pb-10">
                                <h5 class="widget-title mb-10">New products</h5>
                                <div class="bt-1 border-color-1"></div>
                            </div>
                            <div class="single-post clearfix">
                                <div class="image">
                                    <img src="{{ URL::asset('frontend/img/shop/thumbnail-3.jpg') }}" alt="#">
                                </div>
                                <div class="content pt-10">
                                    <h5><a href="#">Chen Cardigan</a></h5>
                                    <p class="price mb-0 mt-5">$99.50</p>
                                    <div class="product-rate">
                                        <div class="product-rating" style="width:90%"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="single-post clearfix">
                                <div class="image">
                                    <img src="{{ URL::asset('frontend/img/shop/thumbnail-4.jpg') }}" alt="#">
                                </div>
                                <div class="content pt-10">
                                    <h6><a href="#">Chen Sweater</a></h6>
                                    <p class="price mb-0 mt-5">$89.50</p>
                                    <div class="product-rate">
                                        <div class="product-rating" style="width:80%"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="single-post clearfix">
                                <div class="image">
                                    <img src="{{ URL::asset('frontend/img/shop/thumbnail-5.jpg') }}" alt="#">
                                </div>
                                <div class="content pt-10">
                                    <h6><a href="#">Colorful Jacket</a></h6>
                                    <p class="price mb-0 mt-5">$25</p>
                                    <div class="product-rate">
                                        <div class="product-rating" style="width:60%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="banner-img wow fadeIn mb-45 animated d-lg-block d-none">
                            <img src="{{ URL::asset('frontend/img/banner/banner-11.jpg') }}" alt="">
                            <div class="banner-text">
                                <span>Women Zone</span>
                                <h4>Save 17% on <br>Office Dress</h4>
                                <a href="#">Shop Now <i class="fi-rs-arrow-right"></i></a>
                            </div>
                        </div> -->
                    </div>
                </div>

                @endif
            </div>
        </section>
      

@endsection


@push('scripts')   

@endpush