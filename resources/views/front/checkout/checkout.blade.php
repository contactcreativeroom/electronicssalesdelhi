@extends('front.layouts.app')

@section('content')

<div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{route('home')}}" rel="nofollow">Home</a>
                    <span></span> Shop
                    <span></span> Checkout
                </div>
            </div>
        </div>
        <section class="mt-50 mb-50">
            <div class="container">
                <!-- <div class="row">
                    <div class="col-lg-6 mb-sm-15">
                        <div class="toggle_info">
                            <span><i class="fi-rs-user mr-10"></i><span class="text-muted">Already have an account?</span> <a href="#loginform" data-bs-toggle="collapse" class="collapsed" aria-expanded="false">Click here to login</a></span>
                        </div>
                        <div class="panel-collapse collapse login_form" id="loginform">
                            <div class="panel-body">
                                <p class="mb-30 font-sm">If you have shopped with us before, please enter your details below. If you are a new customer, please proceed to the Billing &amp; Shipping section.</p>
                                <form method="post">
                                    <div class="form-group">
                                        <input type="text" name="email" placeholder="Username Or Email">
                                    </div>
                                    <div class="form-group">
                                        <input type="password" name="password" placeholder="Password">
                                    </div>
                                    <div class="login_footer form-group">
                                        <div class="chek-form">
                                            <div class="custome-checkbox">
                                                <input class="form-check-input" type="checkbox" name="checkbox" id="remember" value="">
                                                <label class="form-check-label" for="remember"><span>Remember me</span></label>
                                            </div>
                                        </div>
                                        <a href="#">Forgot password?</a>
                                    </div>
                                    <div class="form-group">
                                        <button class="btn btn-md" name="login">Log in</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="toggle_info">
                            <span><i class="fi-rs-label mr-10"></i><span class="text-muted">Have a coupon?</span> <a href="#coupon" data-bs-toggle="collapse" class="collapsed" aria-expanded="false">Click here to enter your code</a></span>
                        </div>
                        <div class="panel-collapse collapse coupon_form " id="coupon">
                            <div class="panel-body">
                                <p class="mb-30 font-sm">If you have a coupon code, please apply it below.</p>
                                <form method="post">
                                    <div class="form-group">
                                        <input type="text" placeholder="Enter Coupon Code...">
                                    </div>
                                    <div class="form-group">
                                        <button class="btn  btn-md" name="login">Apply Coupon</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="divider mt-50 mb-50"></div>
                    </div>
                </div> -->
                <form action="{{ route('checkout') }}" method="post" enctype='multipart/form-data'>
                    @csrf
                <div class="row">
                    <div class="col-md-6">
                     
                        
                        @auth('web')

                        <div id="address-section">
                            @include('front.checkout.address-section')
                        </div>

                        @endauth

                        @guest

                            <div class="form-group">
                                <input type="text" required1="" class="form-control {{ $errors->has('billing.first_name') ? ' is-invalid' : '' }}" placeholder="First name *" name="billing[first_name]" value="{{old('billing.first_name')}}">
                                @if($errors->has('billing.first_name'))
                                    <div class="invalid-feedback">
                                        <div>{{ $errors->first('billing.first_name') }}</div>
                                    </div>
                                @endif
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control {{ $errors->has('billing.last_name') ? ' is-invalid' : '' }}" required1="" placeholder="Last name *" name="billing[last_name]" value="{{old('billing.last_name')}}">
                                @if($errors->has('billing.last_name'))
                                    <div class="invalid-feedback">
                                        <div>{{ $errors->first('billing.last_name') }}</div>
                                    </div>
                                @endif
                            </div>
                            <div class="form-group">
                                <div class="input-group mb-3">
                                    @php 
                                        $config = Helper::getWebsiteConfig('country_code');
                                    @endphp
                                    <span class="input-group-text font-xs" >+@if(!empty($config['country_code'])){{$config['country_code']}}@else{{config('constants.CONTACT.country_code')}}@endif</span>
                                    <input required1="" type="text" class="form-control only-numbers {{ $errors->has('billing.phone') ? ' is-invalid' : '' }}" maxlength="10" placeholder="Phone *" name="billing[phone]" value="{{old('billing.phone')}}">
                                    @if($errors->has('billing.phone'))
                                        <div class="invalid-feedback">
                                            <div>{{ $errors->first('billing.phone') }}</div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            {{-- <div class="form-group">
                                <input type="text" class="form-control {{ $errors->has('billing.company_name') ? ' is-invalid' : '' }}" placeholder="Company Name" name="billing[company_name]" value="{{old('billing.company_name')}}">
                                @if($errors->has('billing.company_name'))
                                    <div class="invalid-feedback">
                                        <div>{{ $errors->first('billing.company_name') }}</div>
                                    </div>
                                @endif
                            </div> --}}
                            {{-- <div class="form-group">
                                <div class="custom_select">
                                    <select class="form-control select-active1 {{ $errors->has('billing.country') ? ' is-invalid' : '' }}" name="billing[country]">
                                        <option value="">Select an option...</option>
                                            <!-- <option value="India" @if(old('billing.country')!=null && old('billing.country')=='India') selected @endif>India</option> -->
                                            @foreach($countries as $key => $country)
                                                <option value="{{$country->name}}" @if(old('billing.country')!=null && old('billing.country')==$country->name) selected @endif>{{$country->name}}</option>
                                            @endforeach
                                    </select>
                                    @if($errors->has('billing.country'))
                                    <div class="invalid-feedback">
                                        <div>{{ $errors->first('billing.country') }}</div>
                                    </div>
                                @endif
                                </div>
                            </div> --}}
                            <div class="form-group">
                                <input type="text" required1="" class="form-control {{ $errors->has('billing.apartment') ? ' is-invalid' : '' }}" placeholder="Area / Locality *"  name="billing[apartment]" value="{{old('billing.apartment')}}">
                                @if($errors->has('billing.apartment'))
                                    <div class="invalid-feedback">
                                        <div>{{ $errors->first('billing.apartment') }}</div>
                                    </div>
                                @endif
                            </div>
                            {{-- <div class="form-group">
                                <input type="text" required1="" class="form-control {{ $errors->has('billing.street') ? ' is-invalid' : '' }}" placeholder="Street *"  name="billing[street]" value="{{old('billing.street')}}">
                                @if($errors->has('billing.street'))
                                    <div class="invalid-feedback">
                                        <div>{{ $errors->first('billing.street') }}</div>
                                    </div>
                                @endif
                            </div> --}}
                            <div class="form-group">
                                <input required1="" type="text" class="form-control {{ $errors->has('billing.city') ? ' is-invalid' : '' }}" placeholder="City / Town *"  name="billing[city]" value="{{old('billing.city')}}">
                                @if($errors->has('billing.city'))
                                    <div class="invalid-feedback">
                                        <div>{{ $errors->first('billing.city') }}</div>
                                    </div>
                                @endif
                            </div>
                            <div class="form-group">
                                <input required1="" type="text" class="form-control {{ $errors->has('billing.state') ? ' is-invalid' : '' }}" placeholder="State *" name="billing[state]" value="{{old('billing.state')}}">
                                @if($errors->has('billing.state'))
                                    <div class="invalid-feedback">
                                        <div>{{ $errors->first('billing.state') }}</div>
                                    </div>
                                @endif
                            </div>
                            <div class="form-group">
                                <input required1="" type="text" class="form-control only-numbers {{ $errors->has('billing.postal') ? ' is-invalid' : '' }}" placeholder="Postcode / ZIP *" name="billing[postal]" value="{{old('billing.postal')}}">
                                @if($errors->has('billing.postal'))
                                    <div class="invalid-feedback">
                                        <div>{{ $errors->first('billing.postal') }}</div>
                                    </div>
                                @endif
                            </div>
                            
                            {{-- <div class="form-group">
                                <input required1="" type="email" class="form-control {{ $errors->has('billing.email') ? ' is-invalid' : '' }}" placeholder="Email address *" name="billing[email]" value="{{old('billing.email')}}">
                                @if($errors->has('billing.email'))
                                    <div class="invalid-feedback">
                                        <div>{{ $errors->first('billing.email') }}</div>
                                    </div>
                                @endif
                            </div> --}}
                            <!-- <div class="form-group">
                                <div class="checkbox">
                                    <div class="custome-checkbox">
                                        <input class="form-check-input" type="checkbox" name="checkbox" id="createaccount">
                                        <label class="form-check-label label_info" data-bs-toggle="collapse" href="#collapsePassword" data-target="#collapsePassword" aria-controls="collapsePassword" for="createaccount"><span>Create an account?</span></label>
                                    </div>
                                </div>
                            </div>
                            <div id="collapsePassword" class="form-group create-account collapse in">
                                <input required1="" type="password" placeholder="Password" name="password">
                            </div> -->
                            <div class="ship_detail">
                                <div class="form-group">
                                    <div class="chek-form">
                                        <div class="custome-checkbox">
                                            <input class="form-check-input" type="checkbox" id="differentaddress" name="shipping_address" @if(old('shipping_address')!=null && old('shipping_address')=='on') checked @endif>
                                            <label class="form-check-label label_info" for="differentaddress"><span>Ship to a different address?</span></label>
                                        </div>
                                    </div>
                                </div>
                        <div id="collapseAddress" class="different_address">
                        <div class="form-group">
                                <input type="text" required1="" class="form-control {{ $errors->has('shipping.first_name') ? ' is-invalid' : '' }}" placeholder="First name *" name="shipping[first_name]"  value="{{old('shipping.first_name')}}">
                                @if($errors->has('shipping.first_name'))
                                    <div class="invalid-feedback">
                                        <div>{{ $errors->first('shipping.first_name') }}</div>
                                    </div>
                                @endif
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control {{ $errors->has('shipping.last_name') ? ' is-invalid' : '' }}" required1="" placeholder="Last name *" name="shipping[last_name]"  value="{{old('shipping.last_name')}}">
                                @if($errors->has('shipping.last_name'))
                                    <div class="invalid-feedback">
                                        <div>{{ $errors->first('shipping.last_name') }}</div>
                                    </div>
                                @endif
                            </div>
                            <div class="form-group">
                                <div class="input-group mb-3">
                                    <span class="input-group-text font-xs" >+@if(!empty($config['country_code'])){{$config['country_code']}}@else{{config('constants.CONTACT.country_code')}}@endif</span>
                                    <input required1="" type="text" class="form-control only-numbers {{ $errors->has('shipping.phone') ? ' is-invalid' : '' }}" maxlength="10" placeholder="Phone *" name="shipping[phone]" value="{{old('shipping.phone')}}">
                                    @if($errors->has('shipping.phone'))
                                        <div class="invalid-feedback">
                                            <div>{{ $errors->first('shipping.phone') }}</div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            {{-- <div class="form-group">
                                <input type="text" class="form-control {{ $errors->has('shipping.company_name') ? ' is-invalid' : '' }}" placeholder="Company Name" name="shipping[company_name]"  value="{{old('shipping.company_name')}}">
                                @if($errors->has('shipping.company_name'))
                                    <div class="invalid-feedback">
                                        <div>{{ $errors->first('shipping.company_name') }}</div>
                                    </div>
                                @endif
                            </div> --}}
                            {{-- <div class="form-group">
                                <div class="custom_select">
                                    <select class="form-control select-active1 {{ $errors->has('shipping.country') ? ' is-invalid' : '' }}" name="shipping[country]">
                                        <option value="">Select an option...</option>
                                            <!-- <option value="India" @if(old('shipping.country')!=null && old('shipping.country')=='India') selected @endif>India</option> -->
                                            @foreach($countries as $key => $country)
                                                <option value="{{$country->name}}" @if(old('shipping.country')!=null && old('shipping.country')==$country->name) selected @endif>{{$country->name}}</option>
                                            @endforeach
                                    </select>
                                    @if($errors->has('shipping.country'))
                                        <div class="invalid-feedback">
                                            <div>{{ $errors->first('shipping.country') }}</div>
                                        </div>
                                    @endif
                                </div>
                            </div> --}}
                            <div class="form-group">
                                <input type="text" required1="" class="form-control {{ $errors->has('shipping.apartment') ? ' is-invalid' : '' }}" placeholder="Area / Locality *"  name="shipping[apartment]" value="{{old('shipping.apartment')}}">
                                @if($errors->has('shipping.apartment'))
                                    <div class="invalid-feedback">
                                        <div>{{ $errors->first('shipping.apartment') }}</div>
                                    </div>
                                @endif
                            </div>
                            {{-- <div class="form-group">
                                <input type="text" required1="" class="form-control {{ $errors->has('shipping.street') ? ' is-invalid' : '' }}" placeholder="Street *"  name="shipping[street]"  value="{{old('shipping.street')}}">
                                @if($errors->has('shipping.street'))
                                    <div class="invalid-feedback">
                                        <div>{{ $errors->first('shipping.street') }}</div>
                                    </div>
                                @endif
                            </div> --}}
                            <div class="form-group">
                                <input required1="" type="text" class="form-control {{ $errors->has('shipping.city') ? ' is-invalid' : '' }}" placeholder="City / Town *"  name="shipping[city]"  value="{{old('shipping.city')}}">
                                @if($errors->has('shipping.city'))
                                    <div class="invalid-feedback">
                                        <div>{{ $errors->first('shipping.city') }}</div>
                                    </div>
                                @endif
                            </div>
                            <div class="form-group">
                                <input required1="" type="text" class="form-control {{ $errors->has('shipping.state') ? ' is-invalid' : '' }}" placeholder="State *" name="shipping[state]" value="{{old('shipping.state')}}">
                                @if($errors->has('shipping.state'))
                                    <div class="invalid-feedback">
                                        <div>{{ $errors->first('shipping.state') }}</div>
                                    </div>
                                @endif
                            </div>
                            <div class="form-group">
                                <input required1="" type="text" class="form-control only-numbers {{ $errors->has('shipping.postal') ? ' is-invalid' : '' }}" placeholder="Postcode / ZIP *" name="shipping[postal]" value="{{old('shipping.postal')}}">
                                @if($errors->has('shipping.postal'))
                                    <div class="invalid-feedback">
                                        <div>{{ $errors->first('shipping.postal') }}</div>
                                    </div>
                                @endif
                            </div>
                            
                            {{-- <div class="form-group">
                                <input required1="" type="email" class="form-control {{ $errors->has('shipping.email') ? ' is-invalid' : '' }}" placeholder="Email address *" name="shipping[email]" value="{{old('shipping.email')}}">
                                @if($errors->has('shipping.email'))
                                    <div class="invalid-feedback">
                                        <div>{{ $errors->first('shipping.email') }}</div>
                                    </div>
                                @endif
                            </div> --}}
                        </div>
                    </div>
                            @endguest
                            <div class="mb-20">
                                <h5>Additional information</h5>
                            </div>
                            <div class="form-group mb-30">
								<select class="form-control {{ $errors->has('order_type') ? ' is-invalid' : '' }}" id="order-type" name="order_type">
									<option value="">Select Order Type *</option>
									@foreach(config('constants.ORDER_TYPE') as $key => $orderType)
										<option value="{{$orderType}}" @if(old('order_type')!=null && old('order_type')==$orderType) selected @elseif(!empty($row) && $row->order_type==$orderType) selected @elseif($orderType==config('constants.ORDER_TYPE_SELECTED')) selected @endif>{{$orderType}}</option>
									@endforeach
								</select>
								@if($errors->has('order_type'))
									<span class="invalid-feedback">
										{{ $errors->first('order_type') }}
									</span>
								@endif
                            </div>
                            <div class="form-group mb-30 d-none">
                                <input type="text" class="form-control {{ $errors->has('customer_gst') ? ' is-invalid' : '' }}" placeholder="Customer GST (optional)" name="customer_gst" disabled value="{{old('customer_gst')}}">
                                @if($errors->has('customer_gst'))
                                    <div class="invalid-feedback">
                                        <div>{{ $errors->first('customer_gst') }}</div>
                                    </div>
                                @endif
                            </div>
                            <div class="form-group mb-30">
                                <textarea rows="5" placeholder="Write Your Message" class="form-control {{ $errors->has('order_notes') ? ' is-invalid' : '' }}" name="order_notes">{{old('order_notes')}}</textarea>
                                @if($errors->has('order_notes'))
                                    <div class="invalid-feedback">
                                        <div>{{ $errors->first('order_notes') }}</div>
                                    </div>
                                @endif
                            </div>
                        
                    </div>
                    <div class="col-md-6">
                        <div class="order_review">
                            <div class="mb-20">
                                <h4>{{ !$isEnquiryWebsite ? 'Your Order Details' : 'Your Enquiry Details' }}</h4>
                            </div>
                            <div class="table-responsive order_table text-center">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th colspan="2">Product</th>
                                            <th>Quantity</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($cart as $cartSingle)
                                            <tr>
                                                <td class="image product-thumbnail">
                                                    <!-- <img src="{{ asset('storage/products/') }}/{{$cartSingle->product_id}}/{{$cartSingle->image}}" alt="#"> -->
                                                    @if($cartSingle->is_variant && $cartSingle->attribute)
                                                        <img src="{{ asset('storage/products/') }}/{{$cartSingle->product_id}}/{{$cartSingle->attribute->image}}" alt="{{$cartSingle->name}}">
                                                    @else
                                                        <img src="{{ asset('storage/products/') }}/{{$cartSingle->product_id}}/{{$cartSingle->image}}" alt="{{$cartSingle->name}}">    
                                                    @endif
                                                </td>
                                                <td>
                                                    <h5><a href="{{route('product',$cartSingle->slug)}}">{{$cartSingle->name}}</a></h5> 
                                                    <!-- <span class="product-qty">x 2</span> -->
                                                    @if($cartSingle->is_variant && $cartSingle->attribute)
                                                        @if(isset($cartSingle->attribute->details))
                                                            <p class="">
                                                                @foreach($cartSingle->attribute->details as $detail)
                                                                    <span class="badge text-dark ps-0 pe-1">{{$detail->attribute_name}}: {{$detail->attribute_option_name}}</span>
                                                                @endforeach
                                                            </p>
                                                        @endif
                                                    @endif
                                                </td>
                                                <td>{{$cartSingle->quantity}}</td>
                                                <td>
                                                    {{$cartSingle->productQuantityPriceShow()}}
                                                    @if($cartSingle->is_tax_included)
                                                        <small class="font-xxs">({{$cartSingle->tax}}% incl.)</small>
                                                    @endif
                                                </td>
                                            </tr>

                                            @php
                                                $config = Helper::getWebsiteConfig('product_services');
                                            @endphp

                                            @if($config['product_services'])

                                                @if(!empty($cartSingle->productServices) && count($cartSingle->productServices) > 0)

                                                    @foreach($cartSingle->productServices as $service)
                                                        @php
                                                            $alreadyService = Helper::serviceAlreadyInCart($cartSingle->product_row_id,$cartSingle->product_attribute_id,$service);
                                                        @endphp

                                                        @if($alreadyService)
                                                        <tr class="service-row">
                                                            <td colspan="4">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="">
                                                                        <img class="btn-shadow-brand hover-up border-radius-5 bg-brand-muted" style="width:80px" src="{{ asset('storage/product-services/') }}/{{$service->id}}/{{$service->image}}" alt="">
                                                                    </div>
                                                                    <div class="pl-10">
                                                                        <h5 class="mb-5 fw-500">
                                                                            {{$service->name}}
                                                                        </h5>
                                                                        <p>Price: {{$service->getPrice()}}</p>
                                                                        <p class="font-sm text-grey-5">{{$service->summary}}</p>
                                                                        <!-- <p class="text-grey-3">{{$service->description}}</p> -->

                                                                        

                                                                    </div>
                                                                    
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        @endif

                                                    @endforeach

                                                @endif
                                            
                                            @endif

                                        @endforeach
                                        
                                        @if(!$isEnquiryWebsite)
                                            @php 
                                                $config = Helper::getWebsiteConfig('local_pickup');
                                            @endphp
                                            @if($config['local_pickup'])
                                                <tr>
                                                    <th>Pickup</th>
                                                    <td colspan="3">
                                                        <div class="chek-form">
                                                            <div class="custome-checkbox">
                                                                <input class="form-check-input" type="checkbox" name="local_pickup" id="local-pickup">
                                                                <label class="form-check-label" for="local-pickup"><span>Local Pickup</span></label>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endif
                                        @endif

                                        <tr>
                                            <th>SubTotal</th>
                                            <td class="product-subtotal" colspan="3">{{$checkout['currency']}}{{$checkout['sub_total']}} (Inclusive of all taxes)</td>
                                        </tr>
                                        @if($checkout['shipping'] > 0)
                                        <tr>
                                            <th>Shipping</th>
                                            <td colspan="3"><em id="shipping" data-value="{{$checkout['shipping_calculate']}}">{{$checkout['currency']}}{{$checkout['shipping']}}</em></td>
                                        </tr>
                                        @endif
                                        @if($checkout['products_service'] > 0)
                                        <tr>
                                            <th>Product(s) Service</th>
                                            <td colspan="3"><em>{{$checkout['currency']}}{{$checkout['products_service']}}</em></td>
                                        </tr>
                                        @endif
                                        @if($checkout['tax'] > 0)
                                        <tr>
                                            <th>Tax</th>
                                            <td colspan="3"><em>{{$checkout['currency']}}{{$checkout['tax']}}</em></td>
                                        </tr>
                                        @endif
                                        @if($checkout['coupon_discount'])
                                        <tr>
                                            <th>Coupon Discount</th>
                                            <td colspan="3"><em>{{$checkout['currency']}}{{$checkout['coupon_discount']}}</em></td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <th>Total</th>
                                            <td colspan="3" class="product-subtotal"><span class="font-xl text-brand fw-900" id="total" data-value="{{$checkout['total_calculate']}}">{{$checkout['currency']}}{{$checkout['total']}}</span></td>
                                        </tr>
                                        
                                    </tbody>
                                </table>
                            </div>
                            
                            @if(!$isEnquiryWebsite)
                                @if(count($allowedPaymentMethods) > 0)
                                <div class="bt-1 border-color-1 mt-30 mb-30"></div>
                                <div class="payment_method">
                                    <div class="mb-25">
                                        <h5>Payment</h5>
                                    </div>
                                    <div class="payment_option">
                                        <!-- <div class="custome-radio">
                                            <input class="form-check-input" required1="" type="radio" name="payment_method" id="exampleRadios3" checked=""  value="bank">
                                            <label class="form-check-label" for="exampleRadios3" data-bs-toggle="collapse" data-target="#bankTranfer" aria-controls="bankTranfer">Direct Bank Transfer</label>
                                            <div class="form-group collapse in" id="bankTranfer">
                                                <p class="text-muted mt-5">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration. </p>
                                            </div>
                                        </div>
                                        <div class="custome-radio">
                                            <input class="form-check-input" required1="" type="radio" name="payment_method" id="exampleRadios4" checked="" value="check">
                                            <label class="form-check-label" for="exampleRadios4" data-bs-toggle="collapse" data-target="#checkPayment" aria-controls="checkPayment">Check Payment</label>
                                            <div class="form-group collapse in" id="checkPayment">
                                                <p class="text-muted mt-5">Please send your cheque to Store Name, Store Street, Store Town, Store State , Store Postcode. </p>
                                            </div>
                                        </div> -->
                                        @if(array_key_exists('instamojo',$allowedPaymentMethods))
                                        <div class="custome-radio">
                                            <input class="form-check-input" required1="" type="radio" name="payment_method" id="instamojoRadio" @if(old('payment_method')!=null && old('payment_method')=='instamojo') checked @endif value="instamojo">
                                            <label class="form-check-label{{ $errors->has('payment_method') ? ' is-invalid' : '' }}" for="instamojoRadio" data-bs-toggle="collapse" data-target="#instamojo" aria-controls="instamojo">Instamojo</label>
                                            <div class="form-group collapse in" id="instamojo">
                                                <p class="text-muted mt-5"></p>
                                            </div>
                                        </div>
                                        @endif
                                        @if(array_key_exists('paypal',$allowedPaymentMethods))
                                        <div class="custome-radio">
                                            <input class="form-check-input" required1="" type="radio" name="payment_method" id="paypalRadio" @if(old('payment_method')!=null && old('payment_method')=='paypal') checked @endif value="paypal">
                                            <label class="form-check-label{{ $errors->has('payment_method') ? ' is-invalid' : '' }}" for="paypalRadio" data-bs-toggle="collapse" data-target="#paypal" aria-controls="paypal">Paypal</label>
                                            <div class="form-group collapse in" id="paypal">
                                                <p class="text-muted mt-5">Pay via PayPal; you can pay with your credit card if you don't have a PayPal account.</p>
                                            </div>
                                        </div>
                                        @endif
                                        <!-- <div class="custome-radio">
                                            <input class="form-check-input" required1="" type="radio" name="payment_method" id="razorpayRadio" checked="" value="razorpay">
                                            <label class="form-check-label" for="razorpayRadio" data-bs-toggle="collapse" data-target="#razorpay" aria-controls="razorpay">Razorpay</label>
                                            <div class="form-group collapse in" id="razorpay">
                                                <p class="text-muted mt-5">Pay via PayPal; you can pay with your credit card if you don't have a PayPal account.</p>
                                            </div>
                                        </div> -->
                                        @if(array_key_exists('cash',$allowedPaymentMethods))
                                        <div class="custome-radio">
                                            <input class="form-check-input {{ $errors->has('payment_method') ? ' is-invalid' : '' }}" required1="" type="radio" name="payment_method" id="cashRadios" @if(old('payment_method')!=null && old('payment_method')=='cash') checked @endif value="cash">
                                            <label class="form-check-label" for="cashRadios" data-bs-toggle="collapse" data-target="#cash" aria-controls="cash">Cash</label>
                                            <div class="form-group collapse in" id="cash">
                                                <p class="text-muted mt-5"></p>
                                            </div>
                                        </div>
                                        @endif
                                        @if(array_key_exists('stripe_card',$allowedPaymentMethods))
                                        <div class="custome-radio">
                                            <input class="form-check-input {{ $errors->has('payment_method') ? ' is-invalid' : '' }}" required1="" type="radio" name="payment_method" id="stripe_card" @if(old('payment_method')!=null && old('payment_method')=='stripe_card') checked @endif value="stripe_card">
                                            <label class="form-check-label" for="stripe_card" data-bs-toggle="collapse" data-target="#stripe_card" aria-controls="stripe_card">Stripe Card</label>
                                            <div class="form-group collapse in" id="stripe_card_message">
                                                <p class="text-muted mt-5"></p>
                                            </div>
                                        </div>
                                        @endif

                                        @if($errors->has('payment_method'))
                                            <div class="invalid-feedback" style="display: inline;">
                                                <div>{{ $errors->first('payment_method') }}</div>
                                            </div>
                                        @endif

                                    </div>
                                </div>
                                @endif
                            @endif
                            
                                @if(!$isEnquiryWebsite)
                                    <div class="place-order-cont">
                                        @if(count($addresses) < 1 && Auth::user())
                                            <p class="text-danger mt-20"><small>* Please add address</small></p>
                                            <a disabled class="btn btn-fill-out btn-block mt-0 disabled w-100" value="">Place Order</a>

                                        @elseif(count($allowedPaymentMethods) <= 0)

                                            <p class="text-danger mt-20"><small>* Currently no Payment method available </small></p>
                                            <a disabled class="btn btn-fill-out btn-block mt-0 disabled w-100" value="">Place Order</a>
                                            
                                        @else
                                            <input type="submit" class="btn btn-fill-out btn-block mt-30" value="Place Order" />
                                        @endif
                                    </div>
                                @else
                                    <div class="place-enquiry-cont">
                                        @if(count($addresses) < 1 && Auth::user())
                                            <p class="text-danger mt-20"><small>* Please add address</small></p>
                                            <a disabled class="btn btn-fill-out btn-block mt-0 disabled w-100" value="">
                                                {{-- Place Enquiry --}}
                                                Request Best Deal
                                            </a>
                                        @else
                                            {{-- <input type="submit" class="btn btn-fill-out btn-block mt-30" value="Place Enquiry" /> --}}
                                            <input type="submit" class="btn btn-fill-out btn-block mt-30" value="Request Best Deal" />
                                        @endif
                                    </div>
                                @endif

                            
                            
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </section>

@endsection


@push('scripts')
    {{-- page specific JS goes here --}}


@endpush