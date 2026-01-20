<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">

    @php 
        $routeKey = Route::current()->uri();
        $seo=Helper::getSeoValues();
    @endphp
    
    @if($routeKey == 'product/{slug}' && isset($product) && $product->seo_title != null && $product->seo_description != null && $product->seo_keywords != null)
        <title>{{$product['seo_title']}}</title>
        <meta name="keywords" content="{{$product['seo_keywords']}}">
        <meta name="description" content="{{$product['seo_description']}}">
    @elseif($routeKey == 'blog-single/{slug}' && isset($blog) && $blog->seo_title != null && $blog->seo_description != null && $blog->seo_keywords != null)
        <title>{{$blog['seo_title']}}</title>
        <meta name="keywords" content="{{$blog['seo_keywords']}}">
        <meta name="description" content="{{$blog['seo_description']}}">
    @elseif($seo)
        <title>{{$seo['seo_title']}}</title>
        <meta name="keywords" content="{{$seo['seo_keywords']}}">
        <meta name="description" content="{{$seo['seo_description']}}">
    @endif
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="google-site-verification" content="Z5iqyoV-NKvK5ZNFXqrjgv5n3M21QxaNdnTK_Yjn50Y" />

    <!-- Favicon -->
    <!-- <link rel="shortcut icon" type="image/x-icon" href="{{ URL::asset('frontend/img/theme/favicon.svg') }}"> -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ Helper::getFavicon() }}">
    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ URL::asset('frontend/css/maind134.css?v=3.4') }}">
    <link rel="stylesheet" href="{{ URL::asset('frontend/css/custom.css') }}">


    



    @php 
        if($routeKey == 'product/{slug}'){
            $facebookPixel = Helper::getFacebookPixelTags($product); 
        }
    @endphp
    
        @if(isset($facebookPixel))
        {!!$facebookPixel['openGraph']!!}
        @endif

        @if(isset($facebookPixel))
        {!!$facebookPixel['script']!!}
        @endif

</head>

<body>

<div class="loader d-none"></div>

    @php 
        $config = Helper::getWebsiteConfig();
        //print '<pre>'; print_r($config); die;
    @endphp

        @if(isset($facebookPixel))
            {!!$facebookPixel['jsonLd']!!}
        @endif

          @include('front.layouts.header')

          <main class="main">
          
            @yield('content')

          
            </main>

      @include('front.layouts.footer')

      @include('front.layouts.modals')


    @php $allProducts = Helper::allProducts(); @endphp
    <div class="d-none" id="autocomp">
        @php print_r(json_encode($allProducts)); @endphp
    </div>

    <!-- Preloader Start -->
    <!-- <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="text-center">
                    <h5 class="mb-10">Now Loading</h5>
                    <div class="loader">
                        <div class="bar bar1"></div>
                        <div class="bar bar2"></div>
                        <div class="bar bar3"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
     -->
    <!-- Vendor JS-->
    <script src="{{ URL::asset('frontend/js/vendor/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/plugins/jquery-ui.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/vendor/modernizr-3.6.0.min.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/vendor/jquery-migrate-3.3.0.min.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/plugins/slick.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/plugins/jquery.syotimer.min.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/plugins/wow.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/plugins/perfect-scrollbar.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/plugins/magnific-popup.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/plugins/select2.min.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/plugins/waypoints.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/plugins/counterup.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/plugins/jquery.countdown.min.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/plugins/images-loaded.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/plugins/isotope.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/plugins/scrollup.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/plugins/jquery.vticker-min.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/plugins/jquery.theia.sticky.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/plugins/jquery.elevatezoom.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/plugins/toastr.min.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/vendor/typeahead.js') }}"></script>
    <!-- Template  JS -->
    <script src="{{ URL::asset('frontend/js/maind134.js?v=3.4') }}"></script>
    <!-- <script src="{{ URL::asset('frontend/js/shopd134.js?v=3.4') }}"></script> -->

    <script src="{{ URL::asset('frontend/js/custom.js') }}"></script>


    <script>
        var site_url = "{{url('/')}}";
        var site_currency = "{{$config['currency_sign']}}";
    </script>
    @include('front.layouts.compare-script')

      @stack('scripts')

      @if(Session::has('message'))

        @if(Session::get('result')==true)
        <script type="text/javascript">
            toastr.success("{{ Session::get('message') }}",'Success');
        </script>
        @endif

        @if(Session::get('result')==false)
        <script type="text/javascript">
            toastr.error("{{ Session::get('message') }}",'Error');
        </script>
        @endif

      @endif

      @if(isset($facebookPixel))
            {!!$facebookPixel['schema']!!}
        @endif

</body>

</html>