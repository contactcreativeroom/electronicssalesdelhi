@extends('front.layouts.app')

@section('content')
<div class="page-header breadcrumb-wrap">
    <div class="container">
        <div class="breadcrumb">
            <a href="{{route('home')}}" rel="nofollow">Home</a>
            <span></span> Pages
            <span></span> Account
        </div>
    </div>
</div>

@if(Auth::user()->email_verified_at == null)
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-6">
                <div class="alert alert-warning text-center mt-4" role="alert">
                    Your email is not verified, please click <a id="verify-email"href="#"><strong>here</strong></a> to verify your email.
                </div>
            </div>
        </div>
    </div>
@endif

<section class="@if(Auth::user()->email_verified_at == null) pt-55 @else pt-150 @endif pb-150">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 m-auto">
                <div class="row">
                    <div class="col-md-4">
                        <div class="dashboard-menu">
                            @include('front.profile.side')
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="tab-content dashboard-content">
                        
                            
                            <div class="tab-pane fade active show" id="profile" role="tabpanel" aria-labelledby="dashboard-tab">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">{{Auth::user()->first_name}} {{Auth::user()->last_name}}! </h5>
                                    </div>
                                    <div class="card-body">
                                        <p class="mb-10">From your account dashboard. you can easily manage your profile</p>
                                        <p><strong>Email:</strong> {{Auth::user()->email}}</p>
                                        <p><strong>Phone:</strong> +{{Auth::user()->country_code}}-{{Auth::user()->phone}}</p>
                                    </div>
                                </div>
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