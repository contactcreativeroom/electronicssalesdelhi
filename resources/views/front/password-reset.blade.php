@extends('front.layouts.app')

@section('content')

<div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{route('home')}}" rel="nofollow">Home</a>
                    <span></span> Forgot Password
                </div>
            </div>
        </div>
        <section class="pt-150 pb-150">
            <div class="container">
                <div class="row">
                    <div class="col-lg-10 m-auto">
                        <div class="row justify-content-center">
                            <div class="col-lg-6">
                                <div class="login_wrap widget-taber-content p-30 background-white border-radius-10 mb-md-5 mb-lg-0 mb-sm-5">
                                    <div class="padding_eight_all bg-white">
                                        <div class="heading_s1">
                                            <h3 class="mb-30">Password Reset</h3>
                                        </div>
                                        <form action="{{ route('password.reset', ['token' => request()->token, 'email' => request()->email ]) }}" method="post">
                                            @csrf
                                            <div class="form-group">
                                                <input type="text" class="form-control {{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" placeholder="Your Email" readonly value="{{request()->email}}">
                                                @if ($errors->has('email'))
                                                    <div class="invalid-feedback">
                                                        <div>{{ $errors->first('email') }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="form-group">
                                                <input type="password" class="form-control {{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" placeholder="Your Password" value="{{old('password')}}">
                                                @if ($errors->has('password'))
                                                    <div class="invalid-feedback">
                                                        <div>{{ $errors->first('password') }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="form-group">
                                                <input type="password" class="form-control {{ $errors->has('password_confirmation') ? ' is-invalid' : '' }}" name="password_confirmation" placeholder="Your Confirm Password" value="{{old('password_confirmation')}}">
                                                @if ($errors->has('password_confirmation'))
                                                    <div class="invalid-feedback">
                                                        <div>{{ $errors->first('password_confirmation') }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="form-group">
                                                <input type="hidden" name="token" value="{{request()->token}}" />
                                                <button type="submit" class="btn btn-fill-out btn-block hover-up" name="submit" value="login">Submit</button>
                                            </div>
                                        </form>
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