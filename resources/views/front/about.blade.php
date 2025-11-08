@extends('front.layouts.app')

@section('content')

<main class="main single-page">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{route('home')}}" rel="nofollow">Home</a>
                    <span></span> About us
                </div>
            </div>
        </div>
        <section class="section-padding">
            <div class="container pt-25 pb-50">
                <div class="row">
                    <div class="col-lg-6 align-self-center mb-lg-0 mb-4">
                        <h6 class="mt-0 mb-15 text-uppercase font-sm text-brand wow fadeIn animated">Our Company</h6>
                        <h1 class="font-heading mb-40">
                            Bringing the Best Electronics to Delhi’s Heart
                        </h1>
                        <p>Welcome to Electronic Sales Delhi – your ultimate destination for premium home and electronic appliances in the vibrant city of Delhi. At our store, we pride ourselves on offering an extensive selection of top-tier products that blend innovation, quality, and functionality.</p>
                        <p>Whether you’re upgrading your living space with state-of-the-art gadgets, investing in durable home appliances, or exploring the latest in technology, we have you covered. With a commitment to excellent customer service and competitive pricing, we aim to be your trusted partner in enhancing your home and lifestyle.</p>
                        <p>Discover the difference with Electronic Sales Delhi, where technology meets reliability, and every product is chosen with care for your satisfaction.</p>
                    </div>
                    <div class="col-lg-6">
                        <img src="{{ URL::asset('frontend/img/page/about-1.png') }}" alt="">
                    </div>
                </div>
            </div>
        </section>
     
    </main>
        
@endsection