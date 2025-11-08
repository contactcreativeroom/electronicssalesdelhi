@extends('front.layouts.app')

@section('content')

<div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{route('home')}}" rel="nofollow">Home</a>
                    <span></span> Shop
                    <span></span> Your Cart
                </div>
            </div>
        </div>
        <section class="mt-50 mb-50">
            <div class="container">
                <div class="row">
                @if(isset($cart) && count($cart) > 0)
                    <div class="col-12">

                        <div id="products-section">
                            @include('front.cart.products-section')
                        </div>
                        
                        <div class="cart-action text-end">
                            <!-- <a class="btn mr-10 mb-sm-15 update-cart"><i class="fi-rs-shuffle mr-10"></i>Update Cart</a> -->
                            <a class="btn" href="{{route('products')}}"><i class="fi-rs-shopping-bag mr-10"></i>
                                {{-- Continue Shopping --}}
                                Choose More Products
                            </a>
                        </div>
                        <div class="divider center_icon mt-50 mb-50"><i class="fi-rs-fingerprint"></i></div>
                        <div class="row mb-50">
                            <div class="col-lg-6 col-md-12">
                            @if($couponEnabled['coupon'] == true)
                                <div class="mb-30">
                                    <div class="heading_s1 mb-3">
                                        <h4>Apply Coupon</h4>
                                    </div>
                                    <div class="total-amount">
                                        <div class="left">
                                            <div class="coupon" id="coupon-cont">
                                                @if($coupon)
                                                    <div class="form-row row justify-content-center">
                                                        <div class="form-group col-lg-6">
                                                            <div class="bg-success py-3 px-1 border rounded text-center"><h5 class="text-white">Coupon code <span class="bg-white text-success p-1">{{$coupon->code}}</span> applied</h5></div>
                                                        </div>
                                                        <div class="form-group col-lg-6">
                                                            <button class="btn  btn-sm" id="remove-coupon" data-code="{{$coupon->code}}"><i class="fi-rs-label mr-10"></i>Remove</button>
                                                        </div>
                                                    </div>
                                                @else
                                                    
                                                        <div class="form-row row justify-content-center">
                                                            <div class="form-group col-lg-6">
                                                                <input class="font-medium form-control" name="Coupon" id="coupon-code" placeholder="Enter Your Coupon">
                                                                <div id="coupon-message"></div>
                                                            </div>
                                                            <div class="form-group col-lg-6">
                                                                <button class="btn  btn-sm" id="apply-coupon"><i class="fi-rs-label mr-10"></i>Apply</button>
                                                            </div>
                                                        </div>
                                                    
                                                @endif
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                            <div class="col-lg-6 col-md-12">
                                <div id="checkout-section">
                                    @include('front.cart.checkout-section')
                                </div>
                            </div>
                        </div>
                    </div>

                    @else

                    <div class="col-12 text-center">
                        <p class="my-3"><i class="fi-rs-shopping-bag mr-10"></i> Cart is Empty</p>
                    </div>

                    @endif
                </div>
            </div>
        </section>

@endsection


@push('scripts')
    {{-- page specific JS goes here --}}


@endpush