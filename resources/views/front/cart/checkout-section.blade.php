
<div class="border p-md-4 p-30 border-radius cart-totals">
    <div class="heading_s1 mb-3">
        <h4>Cart Totals</h4>
    </div>
    <div class="table-responsive">
        <table class="table">
            <tbody>
                <tr>
                    <td class="cart_total_label">Cart Subtotal</td>
                    <td class="cart_total_amount"><span class="font-lg fw-900 text-brand">{{$checkout['currency']}}{{$checkout['sub_total']}}</span></td>
                </tr>
                @if($checkout['shipping'] > 0)
                <tr>
                    <td class="cart_total_label">Shipping</td>
                    <td class="cart_total_amount"> <i class="ti-gift mr-5"></i> {{$checkout['currency']}}{{$checkout['shipping']}}</td>
                </tr>
                @endif
                @if($checkout['products_service'] > 0)
                <tr>
                    <td class="cart_total_label">Product(s) Service</td>
                    <td class="cart_total_amount"> <i class="ti-gift mr-5"></i> {{$checkout['currency']}}{{$checkout['products_service']}}</td>
                </tr>
                @endif
                @if($checkout['tax'] > 0)
                <tr>
                    <td class="cart_total_label">Tax</td>
                    <td class="cart_total_amount"> <i class="ti-gift mr-5"></i> {{$checkout['currency']}}{{$checkout['tax']}}</td>
                </tr>
                @endif
                @if($checkout['coupon_discount'])
                <tr>
                    <td class="cart_total_label">Coupon Discount</td>
                    <td class="cart_total_amount"> <i class="ti-gift mr-5"></i> {{$checkout['currency']}}{{$checkout['coupon_discount']}}</td>
                </tr>
                @endif
                <tr>
                    <td class="cart_total_label">Total</td>
                    <td class="cart_total_amount"><strong><span class="font-xl fw-900 text-brand">{{$checkout['currency']}}{{$checkout['total']}}</span></strong></td>
                </tr>
            </tbody>
        </table>
    </div>
    
    @if($isEnquiryWebsite)
        <a href="{{route('checkout')}}" class="btn "> <i class="fi-rs-box-alt mr-10"></i> 
            {{-- Proceed To Enquiry --}}                
            Request Best Deal                                                    
        </a>
    @else
        <a href="{{route('checkout')}}" class="btn "> <i class="fi-rs-box-alt mr-10"></i> Proceed To Checkout</a>
    @endif
    
</div>