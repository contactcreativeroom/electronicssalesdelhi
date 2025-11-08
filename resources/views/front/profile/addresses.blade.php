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
<section class="pt-150 pb-150">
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
                        
                            
                            <div class="tab-pane fade active show" id="address" role="tabpanel" aria-labelledby="address-tab">
                                @if(count($addresses) > 0)
                                    <div class="row">
                                        @foreach($addresses as $address)
                                        <div class="col-lg-6">
                                            <div class="card mb-3 mb-lg-0">
                                                <div class="card-header">
                                                    <div class="d-flex justify-content-between">
                                                        <h5 class="mb-0">{{$address->first_name}} {{$address->last_name}}</h5>
                                                        <a href="{{route('address.edit',$address->id)}}" class="btn-small">Edit</a>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <address>
                                                    @if($address->company_name != null)
                                                    <strong>Company:</strong> {{$address->company_name}},<br>
                                                    @else
                                                    <br>
                                                    @endif
                                                    {{-- <strong>Email:</strong> {{$address->email}} <br> --}}
                                                    <strong>Phone:</strong>+{{$address->country_code}}-{{$address->phone}} <br>    
                                                    {{$address->apartment}} {{$address->street}}<br> 
                                                     {{$address->city}}, {{$address->state}}, {{$address->postal}}</address>
                                                    <p>{{$address->country}}</p>
                                                    <div class="d-flex justify-content-end">
                                                        
                                                        
                                                        <a class="btn-small set-default-address" data-key="{{$address->id}}" data-is-default="{{$address->is_default}}" >{{$address->is_default ? 'Default' : 'Set Default'}}</a>
                                                        
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                        <!-- <div class="col-lg-6">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5 class="mb-0">Shipping Address</h5>
                                                </div>
                                                <div class="card-body">
                                                    <address>4299 Express Lane<br>
                                                        Sarasota, <br>FL 34249 USA <br>Phone: 1.941.227.4444</address>
                                                    <p>Sarasota</p>
                                                    <a href="#" class="btn-small">Edit</a>
                                                </div>
                                            </div>
                                        </div> -->
                                        @endforeach
                                    </div>
                                @endif

                                <div class="row">
                                    <div class="col-md-12">
                                        <a class="btn btn-fill-out mt-20" href="{{route('address')}}">Add Address</a>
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