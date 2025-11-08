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
                            
                        <div class="tab-pane fade active show" >
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Change Password</h5>
                                    </div>
                                    <div class="card-body">
                                        <form action="{{ route('change.password') }}" method="post" enctype='multipart/form-data'>
                                            @csrf
                                            
                                                <div class="form-group">
                                                    <label>Old Password <span class="required">*</span></label>
                                                    <input  class="form-control square {{ $errors->has('old_password') ? ' is-invalid' : '' }}" name="old_password" type="password">
                                                    @if($errors->has('old_password'))
                                                        <div class="invalid-feedback">
                                                            <div>{{ $errors->first('old_password') }}</div>
                                                        </div>
                                                    @endif
                                                </div>

                                                <div class="form-group">
                                                    <label>New Password <span class="required">*</span></label>
                                                    <input class="form-control square {{ $errors->has('new_password') ? ' is-invalid' : '' }}" name="new_password" type="password">
                                                    @if($errors->has('new_password'))
                                                        <div class="invalid-feedback">
                                                            <div>{{ $errors->first('new_password') }}</div>
                                                        </div>
                                                    @endif
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label>Confirm Password <span class="required">*</span></label>
                                                    <input class="form-control square {{ $errors->has('confirm_password') ? ' is-invalid' : '' }}" name="confirm_password" type="password">
                                                    @if($errors->has('confirm_password'))
                                                        <div class="invalid-feedback">
                                                            <div>{{ $errors->first('confirm_password') }}</div>
                                                        </div>
                                                    @endif
                                                </div>
                                                
                                                <div class="col-md-12">
                                                    <button type="submit" class="btn btn-fill-out submit" name="submit" value="Submit">Save</button>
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
</section>

@endsection


@push('scripts')
    {{-- page specific JS goes here --}}


@endpush