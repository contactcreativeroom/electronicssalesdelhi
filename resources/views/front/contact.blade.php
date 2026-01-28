@extends('front.layouts.app')

@section('content')


<main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{route('home')}}" rel="nofollow">Home</a>
                    <span></span> Contact us
                </div>
            </div>
        </div>
    
        <section class="section-border pt-50 pb-50">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-4 mb-4 mb-md-0">
                        <h4 class="mb-15 text-brand">Office</h4>
                            {!!$config['address']!!}<br>
                        <abbr title="Phone">Phone:</abbr> {{$config['phone']}}<br>
                        <abbr title="Email">Email: </abbr><a href="#" class="__cf_email__">{{$config['email']}}</a><br>
                        <abbr>Monday-Saturday: </abbr><a href="#" class="__cf_email__">{{$config['timings_weekdays']}} </a><br>
                        <abbr>Sunday: </abbr><a href="#" class="__cf_email__"> {{$config['timings_weekend']}}</a><br>
                        @if($config['map_link'] && $config['map_link'] != '' && $config['map_link'] != null && $config['map_link'] != '#')
                            <a class="btn btn-outline btn-sm btn-brand-outline font-weight-bold text-brand bg-white text-hover-white mt-20 border-radius-5 btn-shadow-brand hover-up" target="_blank" href="{{$config['map_link']}}"><i class="fi-rs-marker mr-10"></i>View map</a>
                        @endif
                    </div>
                 
                </div>
            </div>
        </section>
        <section class="pt-50 pb-50">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8 col-lg-10 m-auto">
                        <div class="contact-from-area padding-20-row-col wow FadeInUp">
                            <h3 class="mb-10 text-center">Get In Touch!</h3>
                            <p class="text-muted mb-30 text-center font-sm">Have Any Questions? We're Here To Help! Connect With Our Team Of Customer Care Experts.</p>
                            <form class="contact-form-style" id="contact-form" action="#" method="POST" action="{{ route('contact') }}">
                                @csrf
                                <div class="row">
                                    <div class="col-lg-6 col-md-6">
                                        <div class="input-style mb-20">
                                            <input placeholder="Name" type="text" class="form-control {{$errors->has('name') ? ' is-invalid' : '' }}" name="name" value="{{old('name')}}" />
                                            @if($errors->has('name'))
                                                <span class="invalid-feedback">
                                                   {{ $errors->first('name') }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6">
                                        <div class="input-style mb-20">
                                            <input placeholder="Your Email" type="email" class="form-control {{$errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{old('email')}}" />
                                            @if($errors->has('email'))
                                                <span class="invalid-feedback">
                                                   {{ $errors->first('email') }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6">
                                        <div class="input-style mb-20">
                                            <div class="input-group mb-3">
                                            <span class="input-group-text font-xs" >+@if(!empty($config['country_code'])){{$config['country_code']}}@else{{config('constants.CONTACT.country_code')}}@endif</span>
                                            <input placeholder="Your Phone" type="text" class="form-control only-numbers {{$errors->has('phone') ? ' is-invalid' : '' }}" maxlength="10" name="phone" value="{{old('phone')}}" />
                                            @if($errors->has('phone'))
                                                <span class="invalid-feedback">
                                                   {{ $errors->first('phone') }}
                                                </span>
                                            @endif
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-6 col-md-6">
                                        <div class="input-style mb-20">
                                            <input placeholder="Locality" type="text" class="form-control {{$errors->has('location') ? ' is-invalid' : '' }}" name="location" value="{{ old('location') }}" />
                                            @if($errors->has('location'))
                                                <span class="invalid-feedback">
                                                {{ $errors->first('location') }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12">
                                        <div class="input-style mb-20">
                                            <input placeholder="Subject" type="text" class="form-control {{$errors->has('subject') ? ' is-invalid' : '' }}" name="subject" value="{{old('subject')}}" />
                                            @if($errors->has('subject'))
                                                <span class="invalid-feedback">
                                                   {{ $errors->first('subject') }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12">
                                        <div class="textarea-style mb-30">
                                            <textarea placeholder="Message" class="form-control {{$errors->has('message') ? ' is-invalid' : '' }}" name="message">{{old('message')}}</textarea>
                                            @if($errors->has('message'))
                                                <span class="invalid-feedback">
                                                   {{ $errors->first('message') }}
                                                </span>
                                            @endif
                                        </div>
                                        <button class="submit submit-auto-width" type="submit">Send message</button>
                                    </div>
                                </div>
                            </form>
                            <p class="form-messege"></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
      

@endsection


@push('scripts')
    {{-- page specific JS goes here --}}


@endpush