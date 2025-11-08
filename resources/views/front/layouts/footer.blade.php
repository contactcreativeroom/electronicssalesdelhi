<footer class="main">
        <section class="newsletter p-30 text-white wow fadeIn animated">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-7 mb-md-3 mb-lg-0">
                        <div class="row align-items-center">
                            <div class="col flex-horizontal-center">
                                <img class="icon-email" src="{{ URL::asset('frontend/img/theme/icons/icon-email.svg') }}" alt="">
                                <h4 class="font-size-20 mb-0 ml-3">Sign up to Newsletter</h4>
                            </div>
                            
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <!-- Subscribe Form -->
                        <form class="form-subcriber d-flex wow fadeIn animated">
                            <input type="email" class="form-control bg-white font-small" placeholder="Enter your email" id="subscribe-email">
                            <button class="btn bg-dark text-white" type="submit" id="subscribe">Subscribe</button>
                        </form>
                        <div id="subscribe-message"></div>
                        <!-- End Subscribe Form -->
                    </div>
                </div>
            </div>
        </section>
        <section class="section-padding footer-mid footer-bg-custom">
            <div class="container pt-15 pb-20">
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="widget-about font-md mb-md-5 mb-lg-0">
                            <div class="logo logo-width-1 wow fadeIn animated">
                                <a href="{{route('home')}}"><img src="{{Helper::getDarkLogo()}}" alt="logo"></a>
                            </div>
                            <h5 class="mt-20 mb-10 fw-600 wow fadeIn animated text-white">Contact</h5>
                            @if(!$config['is_enquiry_website'])
                                <p class="wow fadeIn animated text-white">
                                    <strong>Address: </strong>{!!$config['address']!!}
                                </p>
                            @endif
                            <p class="wow fadeIn animated text-white">
                                <strong>Phone: </strong>{{$config['phone']}}
                            </p>
                            <p class="wow fadeIn animated text-white">
                                <strong>Hours: </strong>{{$config['timings_weekdays']}}, Monday - Saturday and Sunday {{$config['timings_weekend']}}
                            </p>
                            @if(count($config['social']) > 0 && 
                            ($config['social']['facebook'] != "" && $config['social']['facebook'] != "#" ||
                            $config['social']['instagram'] != "" && $config['social']['instagram'] != "#" ||
                            $config['social']['twitter'] != "" && $config['social']['twitter'] != "#" ||
                            $config['social']['pinterest'] != "" && $config['social']['pinterest'] != "#" ||
                            $config['social']['youtube'] != "" && $config['social']['youtube'] != "#")
                            )
                                <h5 class="mb-10 mt-30 fw-600 text-white wow fadeIn animated text-white">Follow Us</h5>
                                <div class="mobile-social-icon wow fadeIn animated mb-sm-5 mb-md-0">
                                    @if($config['social']['facebook'] != "" && $config['social']['facebook'] != "#")
                                        <a target="_blank" href="{{$config['social']['facebook']}}"><img class="bg-light" src="{{ URL::asset('frontend/img/theme/icons/icon-facebook.svg') }}" alt=""></a>
                                    @endif

                                    @if($config['social']['instagram'] != "" && $config['social']['instagram'] != "#")
                                        <a target="_blank" href="{{$config['social']['instagram']}}"><img class="bg-light" src="{{ URL::asset('frontend/img/theme/icons/icon-instagram.svg') }}" alt=""></a>
                                    @endif

                                    @if($config['social']['twitter'] != "" && $config['social']['twitter'] != "#")
                                        <a target="_blank" href="{{$config['social']['twitter']}}"><img class="bg-light" src="{{ URL::asset('frontend/img/theme/icons/icon-twitter.svg') }}" alt=""></a>
                                    @endif

                                    @if($config['social']['pinterest'] != "" && $config['social']['pinterest'] != "#")
                                        <a target="_blank" href="{{$config['social']['pinterest']}}"><img class="bg-light" src="{{ URL::asset('frontend/img/theme/icons/icon-pinterest.svg') }}" alt=""></a>
                                    @endif

                                    @if($config['social']['youtube'] != "" && $config['social']['youtube'] != "#")
                                        <a target="_blank" href="{{$config['social']['youtube']}}"><img class="bg-light" src="{{ URL::asset('frontend/img/theme/icons/icon-youtube.svg') }}" alt=""></a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-3">
                        <h5 class="widget-title wow fadeIn animated text-white">Pages</h5>
                        <ul class="footer-list wow fadeIn animated text-white mb-sm-5 mb-md-0">
                            <li><a class="text-white" href="{{route('about')}}">About Us</a></li>
                            <li><a class="text-white" href="{{route('contact')}}">Contact Us</a></li>
                            <li><a class="text-white" href="{{route('login')}}">Sign In</a></li>
                            <li><a class="text-white" href="{{route('cart')}}">View Cart</a></li>
                            <li><a class="text-white" href="{{route('wishlist')}}">My Wishlist</a></li>
                            
                        </ul>
                    </div>
                    <div class="col-lg-2  col-md-3">
                        <h5 class="widget-title wow fadeIn animated text-white">&nbsp;</h5>
                        @php
                            $pages = Helper::getPages();
                        @endphp
                        <ul class="footer-list wow fadeIn animated text-white">
                            @foreach($pages as $page)
                                <li><a class="text-white" href="{{route('page',$page->slug)}}">{{$page->title}}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="col-lg-4">
                        @if($config['is_enquiry_website'])
                            <h5 class="widget-title wow fadeIn animated text-white">Reach Us</h5>
                            <p class="wow fadeIn animated text-white">
                                <strong>Address: </strong>{!!$config['address']!!}
                            </p>
                        </p>
                        @else
                            <h5 class="widget-title wow fadeIn animated text-white">Secured Payment Gateways</h5>
                            <img class="wow fadeIn animated text-white" src="{{ URL::asset('frontend/img/theme/payment-method.png') }}" alt="Payments">
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
        <section class="section-padding footer-mid bg-dark-custom">
            <div class="container pb-20 wow fadeIn animated ">
                <div class="row">
                    <div class="col-12 mb-20">
                        <div class="footer-bottom"></div>
                    </div>
                    <div class="col-lg-6">
                        <p class="float-md-left font-sm text-muted mb-0 text-white">&copy; Copyright {{date('Y')}} <strong class="text-brand"></strong> </p>
                    </div>
                    <div class="col-lg-6">
                        <p class="text-lg-end text-start font-sm text-muted mb-0 text-white">
                            Design and developed by <a target="_blank" href="https://rwkstarnetworks.com" data-toggle="tooltip" data-placement="top" title="www.rwkstarnetworks.com">Rwkstar Networks</a>. All rights reserved
                        </p>
                    </div>
                </div>
            </div>
        </section>

        @if($config['whatsapp'] && $config['whatsapp'] != null && $config['whatsapp'] != '')
        <div class="whatsapp">
            <div class="cr-chat-btn"><a href="{{$config['whatsapp']}}"><img src="{{ URL::asset('frontend/img/whatsapp-2.png') }}" alt="whatsapp"></a></div>
        </div>
        @endif


    </footer>