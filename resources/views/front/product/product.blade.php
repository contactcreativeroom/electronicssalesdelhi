@extends('front.layouts.app')

@section('content')

<div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{route('home')}}" rel="nofollow">Home</a>
                    <span></span> Product
                    <span></span> {{$product->name}}
                </div>
            </div>
        </div>
        <section class="mt-50 mb-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="product-detail accordion-detail">
                            <div class="row mb-50">
                                <div class="col-md-6 col-sm-12 col-xs-12">
                                    <div class="detail-gallery">
                                        <span class="zoom-icon"><i class="fi-rs-search"></i></span>
                                        <!-- MAIN SLIDES -->
                                        <div class="product-image-slider">
                                            
                                            <figure class="border-radius-10">
                                                @if ($product->image == 'esd-logo.png')
                                                    <img class="product-image" src="{{ asset(config('constants.CONFIG.default_product_image')) }}" alt="product image">                                                
                                                @else
                                                    <img class="product-image" src="{{ asset('storage/products/') }}/{{$product->id}}/{{$product->image}}" alt="product image">
                                                @endif
                                            </figure>

                                            @if(!empty($product) && ($product->hover_image != null || $product->hover_image != '' ))
                                                <figure class="border-radius-10">
                                                    <img class="hover-img product-image-hover" src="{{ asset('storage/products/') }}/{{$product->id}}/{{$product->hover_image}}" />
                                                </figure>
                                            @endif

                                            @if(!empty($product) && ($product->images != null || $product->images != '') && count($product->images) > 0)
                                                @foreach($product->images as $image)
                                                <figure class="border-radius-10">
                                                    <img src="{{ asset('storage/products/') }}/{{$product->id}}/gallery/{{$image->image}}" />
                                                </figure>
                                                @endforeach
                                            @endif
                                            
                                        </div>
                                        <!-- THUMBNAILS -->
                                        <div class="slider-nav-thumbnails pl-15 pr-15">

                                        <div>
                                            @if ($product->image == 'esd-logo.png')
                                                <img class="product-image-thumb" src="{{ asset(config('constants.CONFIG.default_product_image')) }}" alt="product image">                                                
                                            @else
                                                <img class="product-image-thumb" src="{{ asset('storage/products/') }}/{{$product->id}}/thumb/{{$product->image}}" alt="product image">
                                            @endif
                                        </div>  
                                        
                                        @if(!empty($product) && ($product->hover_image != null || $product->hover_image != '' ))
                                            <div><img class="hover-img product-image-thumb-hover" src="{{ asset('storage/products/') }}/{{$product->id}}/thumb/{{$product->hover_image}}" /></div>
                                        @endif

                                        @if(!empty($product) && ($product->images != null || $product->images != '') && count($product->images) > 0)
                                            @foreach($product->images as $image)
                                            <div><img src="{{ asset('storage/products/') }}/{{$product->id}}/gallery/thumb/{{$image->image}}" /></div>
                                            @endforeach
                                        @endif

                                        </div>
                                    </div>
                                    <!-- End Gallery -->
                                </div>
                                <div class="col-md-6 col-sm-12 col-xs-12">
                                    <div class="detail-info">
                                        <h2 class="title-detail">{{$product->name}}</h2>
                                        <div class="product-detail-rating">
                                            <div class="pro-details-brand">
                                                <span> Brand: <a href="#">{{$product->brand_name}}</a></span>
                                            </div>
                                            @if($reviewShow)
                                                @if($product->total_rating > 0) 
                                                    <div class="product-rate-cover text-end">
                                                        <div class="product-rate d-inline-block">
                                                            <div class="product-rating" style="width:{{$product->average_rating_percentage}}%">
                                                            </div>
                                                        </div>
                                                        <span class="font-small ml-5 text-muted"> ({{$product->total_rating}} {{$product->total_rating > 1 ? 'reviews' : 'review'}})</span>
                                                    </div>
                                                @else 
                                                
                                                @endif
                                            @endif
                                            
                                        </div>
                                        <div class="clearfix product-price-cover">
                                            <div class="product-price primary-color float-left">
                                                <ins>
                                                    <span class="price text-brand">{{$product->getPrice()}}</span> 
                                                    @if($product->is_tax_included)
                                                        <small class="font-xxs">(Incl. tax)</small>
                                                    @endif
                                                    </ins>
                                                <ins><span class="old-price font-md ml-15">{{$product->getOldPrice()}}</span></ins>
                                                @if(!$product->is_variant)
                                                    <span class="save-price  font-md color3 ml-15">{{$product->getPercentageDiscount()}}</span>
                                                @endif
                                                
                                            </div>
                                        </div>
                                        <div class="bt-1 border-color-1 mt-15 mb-15"></div>

                                        <div class="short-desc mt-20 mb-20">
                                            <p>{{$product->short_description}}</p>
                                        </div>

                                        <ul class="product-meta font-xs color-grey mt-30">
                                            <li class="mb-5">SKU: <a class="product-sku" href="#">{{$product->sku}}</a></li>
                                            @if($product->tags != null) 
                                                <li class="mb-5">Tags:
                                                @foreach(json_decode($product->tags) as $tag)
                                                    <a href="#" rel="tag">{{$tag}}</a>,
                                                @endforeach
                                                </li>
                                            @endif
                                            @if(!$product->is_variant)
                                                <li>Availability:<span class="in-stock text-success ml-5">{{$product->stock}} Items In Stock</span></li>
                                            @else
                                                <li class="availability d-none">Availability:<span class="in-stock text-success ml-5"><span class="availability-count"></span> Items In Stock</span></li>
                                            @endif

                                            <input type="hidden" value="" id="current_stock">
                                            <input type="hidden" id="attribute_id">
                                            
                                        </ul>

                                        
                                        <div class="product_sort_info font-xs mb-30">
                                            <!-- <ul>
                                                <li class="mb-10"><i class="fi-rs-crown mr-5"></i> 1 Year AL Jazeera Brand Warranty</li>
                                                <li class="mb-10"><i class="fi-rs-refresh mr-5"></i> 30 Day Return Policy</li>
                                                <li><i class="fi-rs-credit-card mr-5"></i> Cash on Delivery available</li>
                                            </ul> -->
                                        </div>
                                        <!-- <div class="attr-detail attr-color mb-15">
                                            <strong class="mr-10">Color</strong>
                                            <ul class="list-filter color-filter">
                                                <li><a href="#" data-color="Red"><span class="product-color-red"></span></a></li>
                                                <li><a href="#" data-color="Yellow"><span class="product-color-yellow"></span></a></li>
                                                <li class="active"><a href="#" data-color="White"><span class="product-color-white"></span></a></li>
                                                <li><a href="#" data-color="Orange"><span class="product-color-orange"></span></a></li>
                                                <li><a href="#" data-color="Cyan"><span class="product-color-cyan"></span></a></li>
                                                <li><a href="#" data-color="Green"><span class="product-color-green"></span></a></li>
                                                <li><a href="#" data-color="Purple"><span class="product-color-purple"></span></a></li>
                                            </ul>
                                        </div> -->

                                        @if(isset($groupOthers) && count($groupOthers) > 0)
           
                                            <div class="attr-detail attr-color mb-15">
                                                <strong class="mr-10">Color</strong>
                                                <ul class="list-filter color-filter">
                                                @foreach($groupOthers as $groupOther)

                                                    <li><a href="{{$groupOther->slug}}" data-color="{{$groupOther->name}}"><span class="product-color-{{$groupOther->name}}" style="background:{{$groupOther->code}}"></span>
                                                    <!-- <img src="{{asset('storage/item/'.$groupOther->id.'/'.$groupOther->photo)}}" /> -->
                                                    </a></li>
                                                @endforeach
                                                </ul>
                                            </div>
                                        @endif


                                        <!-- <div class="attr-detail attr-size">
                                            <strong class="mr-10">Size</strong>
                                            <ul class="list-filter size-filter font-small">
                                                <li><a href="#">S</a></li>
                                                <li class="active"><a href="#">M</a></li>
                                                <li><a href="#">L</a></li>
                                                <li><a href="#">XL</a></li>
                                                <li><a href="#">XXL</a></li>
                                            </ul>
                                        </div> -->
                                            
                                            @if(isset($itemattributes) && count($itemattributes) > 0)
                                                <div class="attributes">
                                                    @foreach($itemattributes as $itemattribute)

                                                        <input type="hidden" name="slug" id="slug" value="{{$product->slug}}" />
                                                        <div class="attr-detail attr-size mb-2 attribute-group">
                                                            <strong class="mr-10">{{$itemattribute['attribute_name']}}</strong>

                                                            <ul class="list-filter size-filter font-small attribute-select" data-attribute="{{$itemattribute['attribute_id']}}">
                                                                
                                                                @foreach($itemattribute['options'] as $option)
                                                                <li><a class="attribute-option" data-id="{{$option['attribute_option_id']}}" href="#">{{$option['attribute_option_name']}}</a></li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                        
                                                    @endforeach
                                                </div>
                                            @endif
                                            
                                        <div class="bt-1 border-color-1 mt-30 mb-30"></div>

                                        
                                        @php
                                            $already = Helper::alreadyInCart($product);
                                        @endphp
                                        <div class="detail-extralink product-detail">
                                            <div class="detail-qty border radius @if($already && !$product->is_variant) d-none @endif">
                                                <a href="#" class="change-qty qty-down"><i class="fi-rs-angle-small-down"></i></a>
                                                <span class="qty-val">1</span>
                                                <a href="#" class="change-qty qty-up" data-stock="@if(!$product->is_variant){{$product->stock}}@endif"><i class="fi-rs-angle-small-up"></i></a>
                                            </div>
                                            
                                            <div class="product-extra-link2">


                                                @php
                                                    $disabled = ''; if($product->is_variant){ $disabled = 'disabled'; } 
                                                @endphp

                                                @php
                                                    $stringAdd = $isEnquiryWebsite['is_enquiry_website'] ? 'Add to enquiry' : 'Add to cart' ;
                                                    $stringRemove = $isEnquiryWebsite['is_enquiry_website'] ? 'Remove from enquiry' : 'Remove from Cart' ;
                                                @endphp
                                                
                                                @if($already && !$product->is_variant)
                                                    <button class="button button-delete-from-cart delete-cart" data-key="{{$product->slug}}" data-page="detail">{{$stringRemove}}</button>
                                                @else
                                                    <button class="button button-add-to-cart add-cart {{$disabled}}" {{$disabled}} data-key="{{$product->slug}}" data-page="detail">{{$stringAdd}}</button>
                                                @endif


                                                @php
                                                    $alreadyWishlist = Helper::alreadyInWishlist($product);
                                                @endphp
                                                
                                                @if($alreadyWishlist)
                                                    <a aria-label="Remove from Wishlist" {{$disabled}} class="action-btn hover-up add-wishlist active {{$disabled}}" data-key="{{$product->slug}}"><i class="fi-rs-heart"></i></a>
                                                @else
                                                    <a aria-label="Add To Wishlist" {{$disabled}} class="action-btn hover-up add-wishlist {{$disabled}}" data-key="{{$product->slug}}"><i class="fi-rs-heart"></i></a>
                                                @endif
                                                
                                                <!-- <a aria-label="Compare" class="action-btn hover-up" href="#"><i class="fi-rs-shuffle"></i></a> -->
                                            </div>
                                        </div>
                                        

                                        @php
                                        $config = Helper::getWebsiteConfig('product_services');
                                        @endphp

                                        @if($config['product_services'])
                                            @if(count($product->services) > 0)
                                                <div class="detail-extralink services-cont">
                                                    <h5 class="my-2">Services</h5>
                                                    <div class="row">
                                                        @foreach($product->services as $service)
                                                            @php
                                                                $alreadyService = Helper::serviceAlreadyInCart($product->id,null,$service);
                                                                
                                                            @endphp

                                                            <div class="col-md-12 col-lg-12">
                                                                <div class="hero-card box-shadow-outer-6 wow fadeIn animated mb-10 hover-up d-flex p-3">
                                                                    <div class="hero-card-icon hover-up ">
                                                                        <img class="btn-shadow-brand hover-up border-radius-5 bg-brand-muted" src="{{ asset('storage/product-services/') }}/{{$service->id}}/{{$service->image}}" alt="">
                                                                    </div>
                                                                    <div class="pl-10">
                                                                        <h5 class="mb-5 fw-500">
                                                                            {{$service->name}}
                                                                        </h5>
                                                                        <p>Price: {{$service->getPrice()}}</p>
                                                                        <p class="font-sm text-grey-5">{{$service->summary}}</p>
                                                                        <!-- <p class="text-grey-3">{{$service->description}}</p> -->

                                                                        

                                                                    </div>
                                                                    <div class="pl-10 align-self-center">
                                                                        @if(!$product->is_variant)
                                                                            @if($alreadyService)
                                                                                <button class="button btn-sm p-2 service remove-service" data-key="{{$product->slug}}" data-service="{{$service->slug}}" @if(!$already && !$product->is_variant) disabled @endif>Remove Service</button>
                                                                            @else
                                                                                <button class="button btn-sm p-2 service add-service" data-key="{{$product->slug}}" data-service="{{$service->slug}}" @if(!$already && !$product->is_variant) disabled @endif>Add Service</button>
                                                                            @endif
                                                                        @else
                                                                            <button class="button btn-sm p-2 service add-service" data-key="{{$product->slug}}" data-service="{{$service->slug}}" disabled >Add Service</button>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    <hr>
                                                </div>
                                            @endif
                                        @endif
                                        

                                        <!-- @if(count($product->addons) > 0)
                                        <div class="detail-extralink addons-cont">
                                            <h5 class="my-2">Addons</h5>
                                            <div class="row">
                                                
                                                @foreach($product->addons as $addon)
                                                    <div class="col-md-12 col-lg-12">
                                                        <div class="hero-card box-shadow-outer-6 wow fadeIn animated mb-10 hover-up d-flex p-3">
                                                            <div class="hero-card-icon hover-up ">
                                                                <img class="btn-shadow-brand hover-up border-radius-5 bg-brand-muted" src="{{ asset('storage/product-addons/') }}/{{$addon->id}}/{{$addon->image}}" alt="">
                                                            </div>
                                                            <div class="pl-10">
                                                                <h5 class="mb-5 fw-500">
                                                                    {{$addon->name}}
                                                                </h5>
                                                                <p>Price: {{$addon->getPrice()}}</p>
                                                                <p class="font-sm text-grey-5">{{$addon->summary}}</p>
                                                                <p class="text-grey-3">{{$addon->description}}</p>
                                                            </div>
                                                            <div class="pl-10 align-self-center">
                                                                <button class="button btn-sm p-2 addon add-addon" @if(!$already && !$product->is_variant) disabled @endif">Add Addon</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                                
                                            </div>
                                            <hr>
                                        </div>
                                        @endif -->
                                        
                                    </div>
                                    <!-- Detail Info -->
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-10 m-auto entry-main-content">
                                    <h2 class="section-title style-1 mb-30">Description</h2>
                                    <div class="description mb-50">
                                        {!! $product->description !!}
                                    </div>
                                    <h3 class="section-title style-1 mb-30">Additional info</h3>
                                    <table class="font-md mb-30">
                                        <tbody>
                                            @if($product->brand_name)
                                            <tr class="stand-up">
                                                <th>Brand</th>
                                                <td>
                                                    <p>{{$product->brand_name}}</p>
                                                </td>
                                            </tr>
                                            @endif
                                            
                                            @if($product->length)
                                            <tr class="stand-up">
                                                <th>Length</th>
                                                <td>
                                                    <p>{{$product->length}} inches</p>
                                                </td>
                                            </tr>
                                            @endif
                                            @if($product->width)
                                            <tr class="stand-up">
                                                <th>Width</th>
                                                <td>
                                                    <p>{{$product->width}} inches</p>
                                                </td>
                                            </tr>
                                            @endif
                                            @if($product->height)
                                            <tr class="stand-up">
                                                <th>Height</th>
                                                <td>
                                                    <p>{{$product->height}} inches</p>
                                                </td>
                                            </tr>
                                            @endif
                                            @if($product->weight)
                                            <tr class="stand-up">
                                                <th>Weight</th>
                                                <td>
                                                    <p>{{$product->weight}} Kg</p>
                                                </td>
                                            </tr>
                                            @endif
                                            

                                            @if(count($product->specifications) > 0)
                                                @foreach($product->specifications as $specification)
                                                <tr class="stand-up">
                                                    <th>{{$specification['specification']}}</th>
                                                    <td>
                                                        <p>{{$specification['value']}} @if($specification['units']) {{$specification['units']}} @endif</p>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            @endif

                                            <!-- <tr class="folded-wo-wheels">
                                                <th>Folded (w/o wheels)</th>
                                                <td>
                                                    <p>32.5″L x 18.5″W x 16.5″H</p>
                                                </td>
                                            </tr>
                                            <tr class="folded-w-wheels">
                                                <th>Folded (w/ wheels)</th>
                                                <td>
                                                    <p>32.5″L x 24″W x 18.5″H</p>
                                                </td>
                                            </tr>
                                            <tr class="door-pass-through">
                                                <th>Door Pass Through</th>
                                                <td>
                                                    <p>24</p>
                                                </td>
                                            </tr>
                                            <tr class="frame">
                                                <th>Frame</th>
                                                <td>
                                                    <p>Aluminum</p>
                                                </td>
                                            </tr>
                                            <tr class="weight-wo-wheels">
                                                <th>Weight (w/o wheels)</th>
                                                <td>
                                                    <p>20 LBS</p>
                                                </td>
                                            </tr>
                                            <tr class="weight-capacity">
                                                <th>Weight Capacity</th>
                                                <td>
                                                    <p>60 LBS</p>
                                                </td>
                                            </tr>
                                            <tr class="width">
                                                <th>Width</th>
                                                <td>
                                                    <p>24″</p>
                                                </td>
                                            </tr>
                                            <tr class="handle-height-ground-to-handle">
                                                <th>Handle height (ground to handle)</th>
                                                <td>
                                                    <p>37-45″</p>
                                                </td>
                                            </tr>
                                            <tr class="wheels">
                                                <th>Wheels</th>
                                                <td>
                                                    <p>12″ air / wide track slick tread</p>
                                                </td>
                                            </tr>
                                            <tr class="seat-back-height">
                                                <th>Seat back height</th>
                                                <td>
                                                    <p>21.5″</p>
                                                </td>
                                            </tr>
                                            <tr class="head-room-inside-canopy">
                                                <th>Head room (inside canopy)</th>
                                                <td>
                                                    <p>25″</p>
                                                </td>
                                            </tr>
                                            <tr class="pa_color">
                                                <th>Color</th>
                                                <td>
                                                    <p>Black, Blue, Red, White</p>
                                                </td>
                                            </tr>
                                            <tr class="pa_size">
                                                <th>Size</th>
                                                <td>
                                                    <p>M, S</p>
                                                </td>
                                            </tr> -->
                                        </tbody>
                                    </table>
                                    <!-- <div class="social-icons single-share">
                                        <ul class="text-grey-5 d-inline-block">
                                            <li><strong class="mr-10">Share this:</strong></li>
                                            <li class="social-facebook"><a href="#"><img src="assets/imgs/theme/icons/icon-facebook.svg" alt=""></a></li>
                                            <li class="social-twitter"> <a href="#"><img src="assets/imgs/theme/icons/icon-twitter.svg" alt=""></a></li>
                                            <li class="social-instagram"><a href="#"><img src="assets/imgs/theme/icons/icon-instagram.svg" alt=""></a></li>
                                            <li class="social-linkedin"><a href="#"><img src="assets/imgs/theme/icons/icon-pinterest.svg" alt=""></a></li>
                                        </ul>
                                    </div> -->
                                    @if($reviewShow)
                                    <div id="reviews">
                                    @include('front.product.product-rating')
                                    </div>
                                    
                                    <!--comment form-->
                                    <div class="comment-form">
                                        <h4 class="mb-15">Add a review</h4>
                                        <div class="product-rate d-inline-block mb-30">
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-8 col-md-12">
                                                <form class="form-contact comment_form" action="#" id="commentForm">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="form-group">
                                                                <textarea class="form-control w-100" name="review" required id="review" cols="30" rows="9" placeholder="Write Review"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="form-group">
                                                                <input class="form-control" name="name" id="name" required type="text" placeholder="Name">
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="form-group">
                                                                <input class="form-control" name="email" required id="email" type="email" placeholder="Email">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <button type="submit" class="button button-contactForm" id="submit-review" data-key="{{$product->slug}}">Submit
                                                            Review</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                </div>
                            </div>
                            
                    
                        </div>
                    </div>
                </div>
            </div>
        </section>

@endsection


@push('scripts')
    {{-- page specific JS goes here --}}


@endpush