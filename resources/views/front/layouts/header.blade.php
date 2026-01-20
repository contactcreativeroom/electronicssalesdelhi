<header class="header-area header-style-1 header-height-2">
        <div class="header-top header-top-ptb-1 d-none d-lg-block">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-3 col-lg-4">
                        <div class="header-info">
                            <ul>
                                <li><i class="fi-rs-smartphone"></i> <a class="text-white" href="#">{{$config['phone']}}</a></li>
                                @if($config['map_link'] && $config['map_link'] != '' && $config['map_link'] != null && $config['map_link'] != '#')
                                    <li><i class="fi-rs-marker"></i><a class="text-white" target="_blank" href="{{$config['map_link']}}">Our location</a></li>
                                @endif
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-5 col-lg-4">
                        <!-- <div class="text-center">
                            <div id="news-flash" class="d-inline-block">
                                <ul>
                                    <li>Get great devices up to 50% off <a href="#">View details</a></li>
                                    <li>Supper Value Deals - Save more with coupons</li>
                                    <li>Trendy 25silver jewelry, save up 35% off today <a href="#">Shop now</a></li>
                                </ul>
                            </div>
                        </div> -->
                    </div>
                    <div class="col-xl-4 col-lg-4">
                        <div class="header-info header-info-right">
                            <ul>
                                <!-- <li>
                                    <a class="language-dropdown-active" href="#"> <i class="fi-rs-world"></i> English <i class="fi-rs-angle-small-down"></i></a>
                                    <ul class="language-dropdown">
                                        <li><a href="#"><img src="{{ URL::asset('frontend/img/theme/flag-fr.png') }}" alt="">Français</a></li>
                                        <li><a href="#"><img src="{{ URL::asset('frontend/img/theme/flag-dt.png') }}" alt="">Deutsch</a></li>
                                        <li><a href="#"><img src="{{ URL::asset('frontend/img/theme/flag-ru.png') }}" alt="">Pусский</a></li>
                                    </ul>
                                </li> -->

                                
                                <!-- <li><a href="#"><strong>Brand by California USA</strong></a></li> -->
                                @php
                                    $isEnquiryWebsite = Helper::getWebsiteConfig('is_enquiry_website');
                                    $isEnquiryWebsite = $isEnquiryWebsite['is_enquiry_website'];
                                @endphp
                                
                                @auth('web')
                                    <li>
                                        <a class="language-dropdown-active text-white" href="#"> <i class="fi-rs-user"></i> Profile <i class="fi-rs-angle-small-down"></i></a>
                                        <ul class="language-dropdown">
                                            <li><a href="{{route('profile')}}">Profile</a></li>
                                            <li><a href="{{route('change.password')}}">Password</a></li>
                                            @if($isEnquiryWebsite)
                                                <li><a href="{{route('enquiries')}}">Enquiries</a></li>
                                            @else
                                                <li><a href="{{route('orders')}}">Orders</a></li>
                                            @endif
                                            <li><a href="{{route('addresses')}}">Addresses</a></li>
                                            <li><a href="{{route('logout')}}">Logout</a></li>
                                        </ul>
                                    </li>
                                @endauth

                                @guest
                                    <li><i class="fi-rs-user"></i><a class="text-white" href="{{route('register')}}">Log In / Sign Up</a></li>
                                @endguest


                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-middle header-middle-ptb-1 d-none d-lg-block">
            <div class="container">
                <div class="header-wrap">
                    <div class="logo logo-width-1">
                        <a href="{{route('home')}}"><img src="{{Helper::getLightLogo()}}" alt="logo"></a>
                    </div>
                    <div class="header-right">
                        <div class="search-style-2">
                            <form action="{{url('/products')}}" method="get" >
                                <select class="select-active" name="categories">
                                    @php
                                        $categoriesList = Helper::getCategoriesList(true);
                                    @endphp
                                    <option>All Categories</option>
                                    @foreach($categoriesList as $category)
                                        <option value="{{$category->slug}}">{{$category->name}}</option>
                                    @endforeach
                                </select>
                                <input type="text" placeholder="Search for items..." name="keyword" class="searchproducts" id="keyword" inputmode="search" autocomplete="off" data-smart-search="true" value="@if(isset($_GET['keyword'])){{$_GET['keyword']}}@endif">
                            </form>

                            <!-- <form action="{{url('/results')}}" method="get" class="cd-search fullWidth" autocomplete="off">
                                <input name="q" type="text" placeholder="Search here..." class="searchproducts form-control" inputmode="search" autocomplete="off" data-smart-search="true" />
                                <button type="submit" class="absSearchBtn"><i class="fa fa-search"></i></button>
                            </form> -->

                            
                        </div>
                        <div class="header-action-right">
                            <div class="header-action-2">
                                <div class="header-action-icon-2">
                                    <a href="{{route('wishlist')}}">
                                        <img class="svgInject" alt="Product" src="{{ URL::asset('frontend/img/theme/icons/icon-heart.svg') }}">
                                        <span class="pro-count blue wishlist-count">0</span>
                                    </a>
                                </div>
                                <div class="header-action-icon-2">
                                    <a class="mini-cart-icon" href="{{route('cart')}}">
                                        <img alt="Product" src="{{ URL::asset('frontend/img/theme/icons/icon-cart.svg') }}">
                                        <span class="pro-count blue cart-count">0</span>
                                    </a>
                                    <div class="cart-dropdown-wrap cart-dropdown-hm2">
                                        <ul class="cart-products-cont">
                                            <!-- <li>
                                                <div class="shopping-cart-img">
                                                    <a href="#"><img alt="Product" src="{{ URL::asset('frontend/img/shop/thumbnail-3.jpg') }}"></a>
                                                </div>
                                                <div class="shopping-cart-title">
                                                    <h4><a href="#">Daisy Casual Bag</a></h4>
                                                    <h4><span>1 × </span>$800.00</h4>
                                                </div>
                                                <div class="shopping-cart-delete">
                                                    <a href="#"><i class="fi-rs-cross-small"></i></a>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="shopping-cart-img">
                                                    <a href="#"><img alt="Evara" src="{{ URL::asset('frontend/img/shop/thumbnail-2.jpg') }}"></a>
                                                </div>
                                                <div class="shopping-cart-title">
                                                    <h4><a href="#">Corduroy Shirts</a></h4>
                                                    <h4><span>1 × </span>$3200.00</h4>
                                                </div>
                                                <div class="shopping-cart-delete">
                                                    <a href="#"><i class="fi-rs-cross-small"></i></a>
                                                </div>
                                            </li> -->
                                        </ul>
                                        <div class="shopping-cart-footer">
                                            <div class="shopping-cart-total cart-total">
                                                <h4>Total <span>$0.00</span></h4>
                                            </div>
                                            <div class="shopping-cart-button">
                                                <a href="{{route('cart')}}" class="outline">View cart</a>
                                                
                                                @if($isEnquiryWebsite)
                                                    <a href="{{route('checkout')}}">
                                                        {{-- Place Enquiry --}}
                                                        Request Best Deal
                                                    </a>
                                                @else
                                                    <a href="{{route('checkout')}}">Checkout</a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-bottom header-bottom-bg-color sticky-bar">
            <div class="container">
                <div class="header-wrap header-space-between position-relative">
                    <div class="logo logo-width-1 d-block d-lg-none">
                        <a href="{{route('home')}}"><img src="{{Helper::getLightLogo()}}" alt="logo"></a>
                    </div>
                    <div class="header-nav d-none d-lg-flex">
                        <div class="main-categori-wrap d-none d-lg-block">
                            <a class="categori-button-active" href="#">
                                <span class="fi-rs-apps"></span> Browse Categories
                            </a>
                            <div class="categori-dropdown-wrap categori-dropdown-active-large">
                                <ul>

                                @php
                                    $categories = Helper::getCategories();
                                @endphp

                                @foreach($categories as $category)
                                    <li @if(count($category['children']) > 0) class="has-children" @endif>
                                        <a href="{{route('products',['categories='.$category['slug']])}}">
                                            <!-- <i class="evara-font-dress"></i> -->
                                            {{$category['name']}}</a>
                                        @if(count($category['children']) > 0)
                                        <div class="dropdown-menu">
                                            <ul class="mega-menu d-lg-flex">
                                                <li class="mega-menu-col col-lg-12">
                                                    <ul class="">
                                                        @foreach($category['children'] as $children)
                                                            <li class="mega-menu-col col-lg-12">
                                                                <ul>
                                                                    <li><a class="submenu-title" href="{{route('products',['categories='.$children['slug']])}}">{{$children['name']}}</a>
                                                                    @if(count($children['children']) > 0 )
                                                                        <ul>
                                                                        @foreach($children['children'] as $children1)
                                                                            <li><a class="dropdown-item nav-link nav_item" href="{{route('products',['categories='.$children1['slug']])}}">{{$children1['name']}}</a></li>
                                                                        @endforeach
                                                                        </ul>
                                                                    @endif
                                                                    </li>
                                                                </ul>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </li>
                                            </ul>
                                        </div>
                                        @endif
                                    </li>
                                @endforeach

                                </ul>
                                <!-- <div class="more_categories">Show more...</div> -->
                            </div>
                        </div>
                        <div class="main-menu main-menu-padding-1 main-menu-lh-2 d-none d-lg-block">
                            <nav>
                                <ul>
                                    <li><a class="active" href="{{route('home')}}">Home </a></li>
                                    <li>
                                        <a href="{{route('about')}}">About</a>
                                    </li>
                                    <li>
                                        <a href="{{route('products')}}">Products</a>
                                    </li>
                                    
                                    @php
                                        $pages = Helper::getPages();
                                    @endphp
                                    <!-- @if(count($pages) > 0)
                                        <li><a class="active" href="#">Pages <i class="fi-rs-angle-down"></i></a>
                                            <ul class="sub-menu">
                                                @foreach($pages as $page)
                                                    <li><a href="{{route('page',$page->slug)}}">{{$page->title}}</a></li>
                                                @endforeach
                                            </ul>
                                        </li>
                                    @endif -->

                                    <li>
                                        <a href="{{route('contact')}}">Contact</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="hotline d-none d-lg-block">
                        <p><i class="fi-rs-envelope"></i><span></span> {{$config['email']}} </p>
                    </div>
                    <p class="mobile-promotion">Happy <span class="text-brand">Mother's Day</span>. Big Sale Up to 40%</p>
                    <div class="header-action-right d-block d-lg-none">
                        <div class="header-action-2">
                            <div class="header-action-icon-2">
                                <a href="{{route('wishlist')}}">
                                    <img alt="Evara" src="{{ URL::asset('frontend/img/theme/icons/icon-heart.svg') }}">
                                    <span class="pro-count white wishlist-count">0</span>
                                </a>
                            </div>
                            <div class="header-action-icon-2">
                                <a class="mini-cart-icon" href="{{route('cart')}}">
                                    <img alt="Evara" src="{{ URL::asset('frontend/img/theme/icons/icon-cart.svg') }}">
                                    <span class="pro-count white cart-count">0</span>
                                </a>
                                <div class="cart-dropdown-wrap cart-dropdown-hm2">
                                    <ul>
                                        <li>
                                            <div class="shopping-cart-img">
                                                <a href="#"><img alt="Evara" src="{{ URL::asset('frontend/img/shop/thumbnail-3.jpg') }}"></a>
                                            </div>
                                            <div class="shopping-cart-title">
                                                <h4><a href="#">Plain Striola Shirts</a></h4>
                                                <h3><span>1 × </span>$800.00</h3>
                                            </div>
                                            <div class="shopping-cart-delete">
                                                <a href="#"><i class="fi-rs-cross-small"></i></a>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="shopping-cart-img">
                                                <a href="#"><img alt="Evara" src="{{ URL::asset('frontend/img/shop/thumbnail-4.jpg') }}"></a>
                                            </div>
                                            <div class="shopping-cart-title">
                                                <h4><a href="#">Macbook Pro 2022</a></h4>
                                                <h3><span>1 × </span>$3500.00</h3>
                                            </div>
                                            <div class="shopping-cart-delete">
                                                <a href="#"><i class="fi-rs-cross-small"></i></a>
                                            </div>
                                        </li>
                                    </ul>
                                    <div class="shopping-cart-footer">
                                        <div class="shopping-cart-total">
                                            <h4>Total <span>$383.00</span></h4>
                                        </div>
                                        <div class="shopping-cart-button">
                                            <a href="#">View cart</a>
                                            <a href="#">Checkout</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="header-action-icon-2 d-block d-lg-none">
                                <div class="burger-icon burger-icon-white">
                                    <span class="burger-icon-top"></span>
                                    <span class="burger-icon-mid"></span>
                                    <span class="burger-icon-bottom"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="mobile-header-active mobile-header-wrapper-style">
        <div class="mobile-header-wrapper-inner">
            <div class="mobile-header-top">
                <div class="mobile-header-logo">
                    <a href="{{route('home')}}"><img src="{{Helper::getLightLogo()}}" alt="logo"></a>
                </div>
                <div class="mobile-menu-close close-style-wrap close-style-position-inherit">
                    <button class="close-style search-close">
                        <i class="icon-top"></i>
                        <i class="icon-bottom"></i>
                    </button>
                </div>
            </div>
            <div class="mobile-header-content-area">
                <div class="mobile-search search-style-3 mobile-header-border">
                    <form action="#">
                        <input type="text" placeholder="Search for items…" data-smart-search="true">
                        <button type="submit"><i class="fi-rs-search"></i></button>
                    </form>
                </div>
                <div class="mobile-menu-wrap mobile-header-border">
                    <div class="main-categori-wrap mobile-header-border">
                        <a class="categori-button-active-2" href="#">
                            <span class="fi-rs-apps"></span> Browse Categories
                        </a>
                        <div class="categori-dropdown-wrap categori-dropdown-active-small">
                            <ul>

                                @foreach($categoriesList as $category)
                                    <li><a href="{{route('products',['categories='.$category->slug])}}">{{$category->name}}</a></li>
                                @endforeach
              
                            </ul>
                        </div>
                    </div>
                    <!-- mobile menu start -->
                    <nav>
                        <ul class="mobile-menu">
                            <li><a href="{{route('home')}}">Home</a></li>
                            <li><a href="{{route('about')}}">About</a></li>
                            <li><a href="{{route('products')}}">Products</a></li>
            
                            

                            @foreach($categories as $category)
                                    <li @if(count($category['children']) > 0) class="menu-item-has-children" @endif >
                                        @if(count($category['children']) > 0)<span class="menu-expand"></span> @endif
                                        <a href="{{route('products',['categories='.$category['slug']])}}">{{$category['name']}}</a>
                                        @if(count($category['children']) > 0)
                                        
                                            <ul class="dropdown">
                                                <li @if(count($category['children']) > 0) class="menu-item-has-children" @endif>
                                                @if(count($category['children']) > 0)<span class="menu-expand"></span> @endif
                                                <a href="{{route('products',['categories='.$children['slug']])}}">{{$children['name']}}</a>
                                                    <ul class="dropdown">
                                                        @foreach($category['children'] as $children)
                                                            
                                                                    <li><a href="{{route('products',['categories='.$children['slug']])}}"><strong>{{$children['name']}}</strong></a></li>
                                                                    @if(count($children['children']) > 0)
                                                                        @foreach($children['children'] as $children1)
                                                                            <li><a href="{{route('products',['categories='.$children1['slug']])}}">{{$children1['name']}}</a></li>
                                                                        @endforeach
                                                                    @endif
                                                               
                                                        @endforeach
                                                    </ul>
                                                </li>
                                            </ul>
                                        
                                        @endif
                                    </li>
                                @endforeach



                                <!-- <li><a href="{{route('blogs')}}">Blog</a></li> -->
                                <li><a href="{{route('contact')}}">Contact</a></li>

                            <!-- <li class="menu-item-has-children"><span class="menu-expand"></span><a href="#">Language</a>
                                <ul class="dropdown">
                                    <li><a href="#">English</a></li>
                                    <li><a href="#">French</a></li>
                                    <li><a href="#">German</a></li>
                                    <li><a href="#">Spanish</a></li>
                                </ul>
                            </li> -->
                        </ul>
                    </nav>
                    <!-- mobile menu end -->
                </div>
                <div class="mobile-header-info-wrap mobile-header-border">
                    @if($config['map_link'] && $config['map_link'] != '' && $config['map_link'] != null && $config['map_link'] != '#')
                        <div class="single-mobile-header-info mt-30">
                            <a target="_blank" href="{{$config['map_link']}}"> Our location </a>
                        </div>
                    @endif
                    <div class="single-mobile-header-info">
                        <a class="text-white" href="{{route('register')}}">Log In / Sign Up </a>
                    </div>
                    <div class="single-mobile-header-info">
                        <a class="text-white" href="#">{{$config['phone']}} </a>
                    </div>
                </div>
                <div class="mobile-social-icon">
                    @if(count($config['social']) > 0 && 
                    ($config['social']['facebook'] != "" && $config['social']['facebook'] != "#" ||
                    $config['social']['instagram'] != "" && $config['social']['instagram'] != "#" ||
                    $config['social']['twitter'] != "" && $config['social']['twitter'] != "#" ||
                    $config['social']['pinterest'] != "" && $config['social']['pinterest'] != "#" ||
                    $config['social']['youtube'] != "" && $config['social']['youtube'] != "#")
                    )
                        <h5 class="mb-15 text-grey-4">Follow Us</h5>
                        @if($config['social']['facebook'] != "" && $config['social']['facebook'] != "#")
                            <a target="_blank" href="{{$config['social']['facebook']}}"><img src="{{ URL::asset('frontend/img/theme/icons/icon-facebook.svg') }}" alt=""></a>
                        @endif

                        @if($config['social']['instagram'] != "" && $config['social']['instagram'] != "#")
                            <a target="_blank" href="{{$config['social']['instagram']}}"><img src="{{ URL::asset('frontend/img/theme/icons/icon-instagram.svg') }}" alt=""></a>
                        @endif

                        @if($config['social']['twitter'] != "" && $config['social']['twitter'] != "#")
                            <a target="_blank" href="{{$config['social']['twitter']}}"><img src="{{ URL::asset('frontend/img/theme/icons/icon-twitter.svg') }}" alt=""></a>
                        @endif

                        @if($config['social']['pinterest'] != "" && $config['social']['pinterest'] != "#")
                            <a target="_blank" href="{{$config['social']['pinterest']}}"><img src="{{ URL::asset('frontend/img/theme/icons/icon-pinterest.svg') }}" alt=""></a>
                        @endif

                        @if($config['social']['youtube'] != "" && $config['social']['youtube'] != "#")
                            <a target="_blank" href="{{$config['social']['youtube']}}"><img src="{{ URL::asset('frontend/img/theme/icons/icon-youtube.svg') }}" alt=""></a>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>