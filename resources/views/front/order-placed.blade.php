@extends('front.layouts.app')

@section('content')

<div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{route('home')}}" rel="nofollow">Home</a>
                    <span></span> Order
                    <span></span> Success
                </div>
            </div>
        </div>
        <section id="work" class="mt-40 pt-50 pb-50 section-border">
            <div class="container">
                @if($order->status)
                <div class="row mb-50">
                    <div class="col-lg-12 col-md-12 text-center">
                        <h6 class="mt-0 mb-5 text-uppercase  text-brand font-sm wow fadeIn animated animated" style="visibility: visible;">Thanks!</h6>
                        <h2 class="mt-15 mb-15 text-grey-1 wow fadeIn animated animated" style="visibility: visible;"> Your Order is Successful</h2>
                        <p class="w-50 m-auto text-grey-3 wow fadeIn animated animated" style="visibility: visible;">We will keep you updated</p>
                    </div>
                </div>
                @else
                <div class="row mb-50">
                    <div class="col-lg-12 col-md-12 text-center">
                        <h6 class="mt-0 mb-5 text-uppercase text-danger text-brand font-sm wow fadeIn animated animated" style="visibility: visible;">Payment not done!</h6>
                        <h2 class="mt-15 mb-15 text-grey-1 wow fadeIn animated animated" style="visibility: visible;"> Your Order is not Successful</h2>
                        <p class="w-50 m-auto text-grey-3 wow fadeIn animated animated" style="visibility: visible;">Please make the payment attempt again</p>
                    </div>
                </div>
                @endif
                <div class="row justify-content-center">
                    <div class="col-md-4 text-center mb-md-0 mb-4">
                        <h4 class="mt-30 mb-15 wow fadeIn animated animated" style="visibility: visible;">Order No: {{$order->order_no}}</h4>
                        <p class="text-grey-3 wow fadeIn animated animated" style="visibility: visible;">
                            <strong>Name:</strong> {{$order->first_name}} {{$order->last_name}}<br>
                            <strong>Email:</strong> {{$order->email}} <br>
                            <strong>Phone:</strong> +{{$order->country_code}}-{{$order->phone}}<br>
                            @if($order->status)
                            <strong>Payment Method:</strong> {{ucfirst($order->payment_method)}}<br>
                            @endif
                            @if($order->local_pickup)
                            <strong>Pickup:</strong> Local Pickup<br>
                            @endif
                        </p>
                    </div>
                    @if($order->status)
                    <div class="col-md-4 text-center mb-md-0 mb-4">
                        <h4 class="mt-30 mb-15 wow fadeIn animated animated" style="visibility: visible;">Payment Details</h4>
                        <p class="text-grey-3 wow fadeIn animated animated" style="visibility: visible;">
                            <strong>Sub-total:</strong> {{$order->currency}}{{$order->payment->total}}<br>
                            <strong>Discount:</strong> {{$order->currency}}{{$order->payment->discount}} <br>
                            @if($order->payment->coupon_discount)
                            <strong>Coupon Discount:</strong> {{$order->currency}}{{$order->payment->coupon_discount}} <br>
                            @endif
                            @if($order->shipping && !$order->local_pickup)
                            <strong>Shipping:</strong> {{$order->currency}}{{$order->payment->shipping}} <br>
                            @endif
                            <strong>Tax:</strong> {{$order->currency}}{{$order->payment->tax}} <br>
                            <strong>Amount: {{$order->currency}}{{$order->payment->amount}}</strong>
                            
                        </p>
                    </div>
                    @endif
                    <!-- <div class="col-md-4 text-center mb-md-0 mb-4">
                        <img class="btn-shadow-brand hover-up border-radius-10 bg-brand-muted wow fadeIn animated animated" src="assets/imgs/page/company-2.jpg" alt="" style="visibility: visible;">
                        <h4 class="mt-30 mb-15 wow fadeIn animated animated" style="visibility: visible;">Paris, France</h4>
                        <p class="text-grey-3 wow fadeIn animated animated" style="visibility: visible;">22 Rue des Carmes<br> 75005 Paris</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <img class="btn-shadow-brand hover-up border-radius-10 bg-brand-muted wow fadeIn animated animated" src="assets/imgs/page/company-3.jpg" alt="" style="visibility: visible;">
                        <h4 class="mt-30 mb-15 wow fadeIn animated animated" style="visibility: visible;">Jakarta, Indonesia</h4>
                        <p class="text-grey-3 wow fadeIn animated animated" style="visibility: visible;">2476 Raya Yogyakarta,<br>89090 Indonesia</p>
                    </div> -->
                </div>

                @if(count($order->products) > 0)
                <div class="row justify-content-center">
                    <div class="col-md-8 text-center mb-md-0 mb-4">
                        <h4 class="mt-30 mb-15 wow fadeIn animated animated" style="visibility: visible;">Order Products</h4>
                        <table class="table">
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>SKU</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                @if($order->payment)
                                @if($order->payment->is_state_tax)<th>State Tax</th>@endif
                                @if($order->payment->is_central_tax)<th>Central Tax</th>@endif
                                @if($order->payment->is_integrated_tax)<th>Integrated Tax</th>@endif
                                @endif
                                <th>Tax</th> 
                                <th>Tax Amount</th> 
                                <th>Sub Total</th> 
                            </tr>
                            @foreach($order->products as $product)
                                <tr>
                                    <td>
                                    @if(!empty($product) && ($product->image != null || $product->image != '' ))
                                        <div class="">
                                        <img class="img-fluid img-thumbnail" style="width: 60px" src="{{ asset('storage/products/') }}/{{$product->product_id}}/{{$product->image}}" />
                                        </div>
                                    @endif
                                    </td>
                                    <td>{{$product->name}}</td>
                                    <td>{{$product->sku}}</td>
                                    <td>{{$product->quantity}}</td>
                                    <td>
                                        {{$order->currency}}{{$product->sale_price}}
                                    </td>
                                    @if($order->payment)
                                        @if($order->payment->is_state_tax)<td>@if($product->state_tax_amount) {{$order->currency}}{{$product->state_tax_amount}} ({{$product->state_tax}}% {{$product->state_tax_name}}) @endif</td>@endif
                                        @if($order->payment->is_central_tax)<td>@if($product->central_tax_amount) {{$order->currency}}{{$product->central_tax_amount}} ({{$product->central_tax}}% {{$product->central_tax_name}}) @endif</td>@endif
                                        @if($order->payment->is_integrated_tax)<td>@if($product->integrated_tax_amount) {{$order->currency}}{{$product->integrated_tax_amount}} ({{$product->integrated_tax}}% {{$product->integrated_tax_name}}) @endif</td>@endif
                                    @endif
                                    <td>{{$product->tax}}%</td>
                                    <td>{{$order->currency}}{{$product->tax_value}}</td>
                                    <td>{{$order->currency}}{{$product->sub_total}}</td>
                                </tr>
                                @if(!empty($product->services) && count($product->services) > 0)
                                    @php
                                        $colspan = 8;
                                        if($order->payment){
                                            if($order->payment->is_state_tax){
                                                $colspan++;
                                            }
                                            if($order->payment->is_central_tax){
                                                $colspan++;
                                            }
                                            if($order->payment->is_integrated_tax){
                                                $colspan++;
                                            }
                                        }
                                    @endphp

                                    @foreach($product->services as $service)
                                        
                                        <tr class="service-row">
                                            <td colspan="{{$colspan}}">
                                                <div class="d-flex align-items-center">
                                                    <div class="">
                                                        <img class="btn-shadow-brand hover-up border-radius-5 bg-brand-muted" style="width:80px" src="{{ asset('storage/product-services/') }}/{{$service->id}}/{{$service->image}}" alt="">
                                                    </div>
                                                    <div class="pl-10">
                                                        <h5 class="mb-5 fw-500">
                                                            {{$service->name}}
                                                        </h5>
                                                        <p>Price: {{$order->currency}}{{$service->price}}</p>
                                                        <p class="font-sm text-grey-5">{{$service->summary}}</p>
                                                        <p class="text-grey-3">{{$service->description}}</p>

                                                    </div>
                                                    
                                                </div>
                                            </td>
                                        </tr>
                                @endforeach
                                @endif

                            @endforeach
                        </table>
                    </div>
                </div>
                @endif

            </div>
        </section>

@endsection


@push('scripts')
    {{-- page specific JS goes here --}}


@endpush