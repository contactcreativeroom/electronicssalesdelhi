<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">

    <title>{{config('constants.CONFIG.seo_title')}}</title>
    <meta name="keywords" content="{{config('constants.CONFIG.seo_keywords')}}">
    <meta name="description" content="{{config('constants.CONFIG.seo_description')}}">
    
    
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Favicon -->
    <!-- <link rel="shortcut icon" type="image/x-icon" href="{{ URL::asset('frontend/img/theme/favicon.svg') }}"> -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ Helper::getFavicon() }}">
    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ URL::asset('frontend/css/maind134.css?v=3.4') }}">
    


</head>

<body>
    <main class="main page-404">
        <div class="container">
            <div class="row align-items-center height-100vh text-center">
                <div class="col-lg-8 m-auto">
                    <p class="mb-50"><img src="{{ URL::asset('frontend/img/theme/404.png')}}" alt="" class="hover-up"></p>
                    <h2 class="mb-30">Page Not Found</h2>
                    <p class="font-lg text-grey-700 mb-30">
                        The link you clicked may be broken or the page may have been removed.<br> visit the <a href="{{route('home')}}"> <span> Homepage</span></a> or <a href="{{route('contact')}}"><span>Contact us</span></a> about the problem
                    </p>
                    <form class="contact-form-style text-center" id="contact-form" action="#" method="post">
                        <a class="btn btn-default submit-auto-width font-xs hover-up" href="{{route('home')}}">Back To Home Page</a>
                    </form>
                </div>
            </div>
        </div>
    </main>
    <!-- Vendor JS-->
    <script src="{{ URL::asset('frontend/js/vendor/modernizr-3.6.0.min.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/vendor/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/vendor/jquery-migrate-3.3.0.min.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/plugins/slick.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/plugins/jquery.syotimer.min.js') }}"></script>
    <script src="{{ URL::asset('frontend/js/plugins/wow.js') }}"></script>\
    <script src="{{ URL::asset('frontend/js/plugins/jquery-ui.js') }}"></script>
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
    <!-- Template  JS -->
    <script src="{{ URL::asset('frontend/js/maind134.js?v=3.4') }}"></script>

    <script src="{{ URL::asset('frontend/js/custom.js') }}"></script>


    <script>
        var site_url = "{{url('/')}}";
    </script>
        

      @stack('scripts')

</body>

</html>