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
                        
                            
                        <div class="tab-pane fade active show" id="account-detail" role="tabpanel" aria-labelledby="account-detail-tab">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Address Details</h5>
                                    </div>
                                    <div class="card-body">
                                        <form action="{{ route('address') }}" method="post" enctype='multipart/form-data'>
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-6">
                                                    <label>First Name <span class="required">*</span></label>
                                                    <input  class="form-control square {{ $errors->has('first_name') ? ' is-invalid' : '' }}" name="first_name" type="text" value="@if(old('first_name')!=null){{old('first_name')}}@elseif(!empty($address->first_name)){{$address->first_name}}@endif">
                                                    @if($errors->has('first_name'))
                                                        <div class="invalid-feedback">
                                                            <div>{{ $errors->first('first_name') }}</div>
                                                        </div>
                                                    @endif
                                                </div>

                                                <div class="form-group col-md-6">
                                                    <label>Last Name <span class="required">*</span></label>
                                                    <input class="form-control square {{ $errors->has('last_name') ? ' is-invalid' : '' }}" name="last_name" type="text" value="@if(old('last_name')!=null){{old('last_name')}}@elseif(!empty($address->last_name)){{$address->last_name}}@endif">
                                                    @if($errors->has('last_name'))
                                                        <div class="invalid-feedback">
                                                            <div>{{ $errors->first('last_name') }}</div>
                                                        </div>
                                                    @endif
                                                </div>
                                                {{-- <div class="form-group col-md-12">
                                                    <label>Company Name </label>
                                                    <input  class="form-control square {{ $errors->has('company_name') ? ' is-invalid' : '' }}" name="company_name" type="text" value="@if(old('company_name')!=null){{old('company_name')}}@elseif(!empty($address->company_name)){{$address->company_name}}@endif">
                                                    @if($errors->has('company_name'))
                                                        <div class="invalid-feedback">
                                                            <div>{{ $errors->first('company_name') }}</div>
                                                        </div>
                                                    @endif
                                                </div> --}}
                                                {{-- <div class="form-group col-md-12">
                                                    <label>Email Address <span class="required">*</span></label>
                                                    <input  class="form-control square {{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" type="email" value="@if(old('email')!=null){{old('email')}}@elseif(!empty($address->email)){{$address->email}}@endif">
                                                    @if($errors->has('email'))
                                                        <div class="invalid-feedback">
                                                            <div>{{ $errors->first('email') }}</div>
                                                        </div>
                                                    @endif
                                                </div> --}}
                                                <div class="form-group col-md-12">
                                                    <label>Phone <span class="required">*</span></label>
                                                    @php 
                                                        $config = Helper::getWebsiteConfig('country_code');
                                                    @endphp
                                                    <div class="input-group mb-3">
                                                        <span class="input-group-text font-xs" >+@if(!empty($config['country_code'])){{$config['country_code']}}@else{{config('constants.CONTACT.country_code')}}@endif</span>
                                                        <input  class="form-control square {{ $errors->has('phone') ? ' is-invalid' : '' }} only-numbers" name="phone" type="text" maxlength="10" value="@if(old('phone')!=null){{old('phone')}}@elseif(!empty($address->phone)){{$address->phone}}@endif">
                                                        @if($errors->has('phone'))
                                                            <div class="invalid-feedback">
                                                                <div>{{ $errors->first('phone') }}</div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                             
                                                <div class="row">
                                                    {{-- <div class="form-group col-md-6"> --}}
                                                    <div class="form-group col-md-12">
                                                        <label>Area / Locality <span class="required">*</span></label>
                                                        <input  class="form-control square {{ $errors->has('apartment') ? ' is-invalid' : '' }}" name="apartment" type="text" value="@if(old('apartment')!=null){{old('apartment')}}@elseif(!empty($address->apartment)){{$address->apartment}}@endif">
                                                        @if($errors->has('apartment'))
                                                            <div class="invalid-feedback">
                                                                <div>{{ $errors->first('apartment') }}</div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    {{--
                                                    <div class="form-group col-md-6">
                                                        <label>Street <span class="required">*</span></label>
                                                        <input  class="form-control square {{ $errors->has('street') ? ' is-invalid' : '' }}" name="street" type="text" value="@if(old('street')!=null){{old('street')}}@elseif(!empty($address->street)){{$address->street}}@endif">
                                                        @if($errors->has('street'))
                                                            <div class="invalid-feedback">
                                                                <div>{{ $errors->first('street') }}</div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    --}}
                                                </div>
                                                <div class="row">
                                                    <div class="form-group col-md-6">
                                                        <label>City <span class="required">*</span></label>
                                                        <input  class="form-control square {{ $errors->has('city') ? ' is-invalid' : '' }}" name="city" type="text" value="@if(old('city')!=null){{old('city')}}@elseif(!empty($address->city)){{$address->city}}@endif">
                                                        @if($errors->has('city'))
                                                            <div class="invalid-feedback">
                                                                <div>{{ $errors->first('city') }}</div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <label>State <span class="required">*</span></label>
                                                        <input  class="form-control square {{ $errors->has('state') ? ' is-invalid' : '' }}" name="state" type="text" value="@if(old('state')!=null){{old('state')}}@elseif(!empty($address->state)){{$address->state}}@endif">
                                                        @if($errors->has('state'))
                                                            <div class="invalid-feedback">
                                                                <div>{{ $errors->first('state') }}</div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="form-group col-md-12">
                                                    <label>Postal <span class="required">*</span></label>
                                                    <input  class="form-control square {{ $errors->has('postal') ? ' is-invalid' : '' }} only-numbers" name="postal" type="text" value="@if(old('postal')!=null){{old('postal')}}@elseif(!empty($address->postal)){{$address->postal}}@endif">
                                                    @if($errors->has('postal'))
                                                        <div class="invalid-feedback">
                                                            <div>{{ $errors->first('postal') }}</div>
                                                        </div>
                                                    @endif
                                                </div>
                                                {{-- <div class="row">
                                                    <div class="form-group col-md-6">
                                                        <label>Country <span class="required">*</span></label>
                                                        <input  class="form-control square {{ $errors->has('country') ? ' is-invalid' : '' }}" name="country" type="text" value="@if(old('country')!=null){{old('country')}}@elseif(!empty($address->country)){{$address->country}}@endif">
                                                        @if($errors->has('country'))
                                                            <div class="invalid-feedback">
                                                                <div>{{ $errors->first('country') }}</div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <label>Postal <span class="required">*</span></label>
                                                        <input  class="form-control square {{ $errors->has('postal') ? ' is-invalid' : '' }} only-numbers" name="postal" type="text" value="@if(old('postal')!=null){{old('postal')}}@elseif(!empty($address->postal)){{$address->postal}}@endif">
                                                        @if($errors->has('postal'))
                                                            <div class="invalid-feedback">
                                                                <div>{{ $errors->first('postal') }}</div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div> --}}
                                                <!-- <div class="form-group">
                                                    <div class="custome-checkbox">
                                                        <input class="form-check-input {{ $errors->has('privacy') ? ' is-invalid' : '' }}" type="checkbox" name="privacy" id="default" @if(old('default')) checked @endif>
                                                        <label class="form-check-label" for="default"><span>Default address</span></label>
                                                        @if($errors->has('default'))
                                                            <div class="invalid-feedback">
                                                                <div>{{ $errors->first('default') }}</div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div> -->
                                                <input type="hidden" name="id" value="@if(!empty($address->id)){{$address->id}}@endif">
                                                <div class="col-md-12">
                                                    <button type="submit" class="btn btn-fill-out submit" name="submit" value="Submit">Save</button>
                                                    <a class="btn btn-fill-out" href="{{route('addresses')}}">List</a>
                                                </div>
                                            </div>
                                        </form>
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