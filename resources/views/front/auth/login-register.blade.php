@extends('front.layouts.app')

@section('content')

<div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{route('home')}}" rel="nofollow">Home</a>
                    <span></span> Login / Register
                </div>
            </div>
        </div>
        <section class="pt-150 pb-150">
            <div class="container">
                <div class="row">
                    <div class="col-lg-10 m-auto">
                        <div class="row">
                            <div class="col-lg-5">
                                <div class="login_wrap widget-taber-content p-30 background-white border-radius-10 mb-md-5 mb-lg-0 mb-sm-5">
                                    <div class="padding_eight_all bg-white">
                                        <div class="heading_s1">
                                            <h3 class="mb-30">Login</h3>
                                        </div>
                                        <form action="{{ route('login') }}" method="post">
                                            @csrf
                                            <div class="form-group">
                                                <input type="text" class="form-control {{ (old('login') != null && $errors->has('email')) ? ' is-invalid' : '' }}" name="email" placeholder="Your Email" value="{{old('email')}}">
                                                @if (old('login') != null && $errors->has('email'))
                                                    <div class="invalid-feedback">
                                                        <div>{{ $errors->first('email') }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="form-group">
                                                <input class="form-control {{ (old('login') != null &&  $errors->has('password')) ? ' is-invalid' : '' }}" type="password" name="password" placeholder="Password">
                                                @if (old('login') != null && $errors->has('password'))
                                                    <div class="invalid-feedback">
                                                        <div>{{ $errors->first('password') }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="login_footer form-group">
                                                <div class="chek-form">
                                                    <div class="custome-checkbox">
                                                        <input class="form-check-input" type="checkbox" name="remember" id="exampleCheckbox1" @if(old('remember') != null && old('remember')) checked @endif>
                                                        <label class="form-check-label" for="exampleCheckbox1"><span>Remember me</span></label>
                                                    </div>
                                                </div>
                                                <a class="text-muted" href="{{route('forgot.password')}}">Forgot password?</a>
                                            </div>
                                            <div class="form-group">
                                                <button type="submit" class="btn btn-fill-out btn-block hover-up" name="login" value="login">Log in</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-1"></div>
                            <div class="col-lg-6">
                                <div class="login_wrap widget-taber-content p-30 background-white border-radius-5">
                                    <div class="padding_eight_all bg-white">
                                        <div class="heading_s1">
                                            <h3 class="mb-30">Create an Account</h3>
                                        </div>
                                        <form action="{{ route('register') }}" method="post">
                                            @csrf
                                            <div class="row">
                                                <div class="col">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control {{ (old('register') != null && $errors->has('first_name')) ? ' is-invalid' : '' }}" name="first_name" placeholder="First Name" value="{{old('first_name')}}">
                                                        @if (old('register') != null && $errors->has('first_name'))
                                                            <div class="invalid-feedback">
                                                                <div>{{ $errors->first('first_name') }}</div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control {{ (old('register') != null && $errors->has('last_name')) ? ' is-invalid' : '' }}" name="last_name" placeholder="Last Name" value="{{old('last_name')}}">
                                                        @if (old('register') != null && $errors->has('last_name'))
                                                            <div class="invalid-feedback">
                                                                <div>{{ $errors->first('last_name') }}</div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            <div>
                                            
                                            <div class="form-group">
                                                <input type="email" class="form-control {{ (old('register') != null && $errors->has('email')) ? ' is-invalid' : '' }}" name="email" placeholder="Email" value="{{old('email')}}">
                                                @if (old('register') != null && $errors->has('email'))
                                                    <div class="invalid-feedback">
                                                        <div>{{ $errors->first('email') }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="form-group">
                                                <div class="input-group mb-3">
                                                    @php 
                                                        $config = Helper::getWebsiteConfig('country_code');
                                                    @endphp
                                                    <span class="input-group-text font-xs" >+@if(!empty($config['country_code'])){{$config['country_code']}}@else{{config('constants.CONTACT.country_code')}}@endif</span>
                                                    <input type="text" class="form-control only-numbers {{ (old('register') != null && $errors->has('phone')) ? ' is-invalid' : '' }}" maxlength="10" name="phone" placeholder="Phone" value="{{old('phone')}}">
                                                    @if (old('register') != null && $errors->has('phone'))
                                                        <div class="invalid-feedback">
                                                            <div>{{ $errors->first('phone') }}</div>
                                                        </div>
                                                    @endif
                                                </div>
                                                
                                            </div>
                                            <div class="form-group">
                                                <input type="password" class="form-control {{ (old('register') != null && $errors->has('password')) ? ' is-invalid' : '' }}" name="password" placeholder="Password">
                                                @if (old('register') != null && $errors->has('password'))
                                                    <div class="invalid-feedback">
                                                        <div>{{ $errors->first('password') }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="form-group">
                                                <input type="password" class="form-control {{ (old('register') != null && $errors->has('confirm_password')) ? ' is-invalid' : '' }}" name="confirm_password" placeholder="Confirm password">
                                                @if (old('register') != null && $errors->has('confirm_password'))
                                                    <div class="invalid-feedback">
                                                        <div>{{ $errors->first('confirm_password') }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="login_footer form-group">
                                                <div class="chek-form">
                                                    <div class="custome-checkbox">
                                                        <input class="form-check-input {{ $errors->has('privacy') ? ' is-invalid' : '' }}" type="checkbox" name="privacy" id="exampleCheckbox12" @if(old('register') != null && old('privacy')) checked @endif>
                                                        <label class="form-check-label" for="exampleCheckbox12"><a target="_blank" href="{{route('terms')}}"><span>I agree to Terms &amp; Policy.</span></a></label>
                                                        @if (old('register') != null && $errors->has('privacy'))
                                                            <div class="invalid-feedback">
                                                                <div>{{ $errors->first('privacy') }}</div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                                <a href="#"><i class="fi-rs-book-alt mr-5 text-muted"></i>Lean more</a>
                                            </div>
                                            <div class="form-group">
                                                <button type="submit" class="btn btn-fill-out btn-block hover-up" name="register" value="regiater">Submit &amp; Register</button>
                                            </div>
                                        </form>
                                       
                                        <!-- <div class="text-muted text-center">Already have an account? <a href="#">Sign in now</a></div> -->
                                    </div>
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