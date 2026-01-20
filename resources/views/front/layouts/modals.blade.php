
       <!-- Modal -->
    <div class="modal fade custom-modal" id="onloadModal" tabindex="-1" aria-labelledby="onloadModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="modal-body">
                        <div class="deal" style="background-image: url('{{ URL::asset('frontend/img/banner/menu-banner-7.png') }}')">
                            <div class="deal-top">
                                <h2 class="text-brand">Deal of the Day</h2>
                                <h5>Limited quantities.</h5>
                            </div>
                            <div class="deal-content">
                                <h6 class="product-title"><a href="#">Summer Collection New Morden Design</a></h6>
                                <div class="product-price"><span class="new-price">$139.00</span><span class="old-price">$160.99</span></div>
                            </div>
                            <div class="deal-bottom">
                                <p>Hurry Up! Offer End In:</p>
                                <div class="deals-countdown" data-countdown="2025/03/25 00:00:00"><span class="countdown-section"><span class="countdown-amount hover-up">03</span><span class="countdown-period"> days </span></span><span class="countdown-section"><span class="countdown-amount hover-up">02</span><span class="countdown-period"> hours </span></span><span class="countdown-section"><span class="countdown-amount hover-up">43</span><span class="countdown-period"> mins </span></span><span class="countdown-section"><span class="countdown-amount hover-up">29</span><span class="countdown-period"> sec </span></span></div>
                                <a href="#" class="btn hover-up">Shop Now <i class="fi-rs-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
            </div>
        </div>
    </div>



    <div class="modal fade" id="compareModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">

                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                <div class="modal-body">

                    @php
                        $compareProducts = Helper::compareProduct();
                    @endphp

                    <h3 class="mb-20">Products Compare</h3>
                    @if(count($compareProducts) == 1)
                        <div class="compare-select-wrapper mb-5">
                            <label class="mb-2 fw-600">Select another product</label>

                            <select class="form-select select-compare-product">
                                <option value="">-- Select Product --</option>
                            </select>
                        </div>
                    @endif
                    {{-- <h6 class="text-body mb-40">There are <span class="text-brand">{{count($compareProducts)}}</span> products to compare</h6> --}}

                    @if(count($compareProducts))
                    <div class="table-responsive">
                        <table class="table table-compare text-center">
                            <tbody>

                            {{-- IMAGE --}}
                            <tr>
                                <td>Preview</td>
                                @foreach($compareProducts as $product)
                                    <td data-id="{{ $product->id }}">
                                        <img src="{{ asset('storage/products/'.$product->id.'/thumb/'.$product->image) }}" width="120">
                                    </td>
                                @endforeach
                            </tr>

                            {{-- NAME --}}
                            <tr>
                                <td>Name</td>
                                @foreach($compareProducts as $product)
                                    <td data-id="{{ $product->id }}">
                                        {{ $product->name }}
                                    </td>
                                @endforeach
                            </tr>

                            {{-- PRICE --}}
                            <tr>
                                <td>Price</td>
                                @foreach($compareProducts as $product)
                                    <td data-id="{{ $product->id }}">
                                        ₹{{ number_format($product->price) }}
                                    </td>
                                @endforeach
                            </tr>

                            {{-- DESCRIPTION --}}
                            <tr>
                                <td>Description</td>
                                @foreach($compareProducts as $product)
                                    <td data-id="{{ $product->id }}">
                                        {!! $product->short_description !!}
                                    </td>
                                @endforeach
                            </tr>

                        

                            @foreach($compareProducts[0]->specifications as $specificationMain)
                            <tr class="pr_stock">
                                <td>{{ $specificationMain->specification }}</td>
                                @foreach($compareProducts as $product)
                                    <td class="row_stock">
                                        <ul>
                                            @foreach($product->specifications as $specification)
                                                @if($specification->specification == $specificationMain->specification)
                                                    {{ $specification->value }} @if($specification->units) {{ $specification->units }} @endif
                                                    </li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    </td>
                                @endforeach
                            </tr>
                            @endforeach

                            {{-- <tr class="pr_stock">
                                <td class="text-muted font-sm fw-600 font-heading">Specifications</td>
                                @foreach($compareProducts as $product)
                                    <td class="row_stock">
                                        <ul>
                                            @foreach($product->specifications as $specification)
                                                <li><b>{{ $specification->specification }}</b>:
                                                {{ $specification->value }} @if($specification->units) {{ $specification->units }} @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </td>
                                @endforeach
                            </tr> --}}
                             

                            

                            {{-- Buy Now --}}
                            <tr class="pr_add_to_cart">
                                <td>Buy Now</td>
                                @foreach($compareProducts as $product)
                                    <td class="row_btn product-cart-wrap" style="position: unset;">
                                        {{-- <a href="{{ route('product', $product->slug) }}" target="_blank"
                                        class="btn btn-sm">
                                            View Product
                                        </a> --}}
                                        <div class="product-action-1 show" style="position: unset;">
                                            <a aria-label="View Product" class="action-btn hover-up" href="{{ route('product', $product->slug) }}" target="_blank"><i class="fi-rs-eye"></i></a>
                                            @php                                                            
                                            $already = Helper::alreadyInCart($product);
                                            @endphp

                                            @if($already)
                                                <a aria-label="Remove From Cart" class="action-btn hover-up delete-cart" data-key="{{ $product->slug }}" data-page="list"><i class="fi-rs-trash"></i></a>
                                            @else
                                                <a aria-label="Add To Cart" class="action-btn hover-up add-cart" data-key="{{ $product->slug }}" data-page="list"><i class="fi-rs-shopping-bag-add"></i></a>
                                            @endif
                                        </div>
                                    </td>
                                @endforeach
                            </tr>

                            {{-- REMOVE --}}
                            <tr>
                                <td></td>
                                @foreach($compareProducts as $product)
                                    <td data-id="{{ $product->id }}">
                                        <a href="javascript:void(0)"
                                        class="remove-compare text-danger"
                                        data-id="{{ $product->id }}">
                                            Remove
                                        </a>
                                    </td>
                                @endforeach
                            </tr>

                            </tbody>
                        </table>
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>

    

    <!-- Quick view -->
    <!-- <div class="modal fade custom-modal" id="quickViewModal" tabindex="-1" aria-labelledby="quickViewModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 col-sm-12 col-xs-12">
                            <div class="detail-gallery">
                                <span class="zoom-icon"><i class="fi-rs-search"></i></span>
                                
                                <div class="product-image-slider">
                                    <figure class="border-radius-10">
                                        <img src="{{ URL::asset('frontend/img/shop/product-16-2.jpg') }}" alt="product image">
                                    </figure>
                                    <figure class="border-radius-10">
                                        <img src="{{ URL::asset('frontend/img/shop/product-16-1.jpg') }}" alt="product image">
                                    </figure>
                                    <figure class="border-radius-10">
                                        <img src="{{ URL::asset('frontend/img/shop/product-16-3.jpg') }}" alt="product image">
                                    </figure>
                                    <figure class="border-radius-10">
                                        <img src="{{ URL::asset('frontend/img/shop/product-16-4.jpg') }}" alt="product image">
                                    </figure>
                                    <figure class="border-radius-10">
                                        <img src="{{ URL::asset('frontend/img/shop/product-16-5.jpg') }}" alt="product image">
                                    </figure>
                                    <figure class="border-radius-10">
                                        <img src="{{ URL::asset('frontend/img/shop/product-16-6.jpg') }}" alt="product image">
                                    </figure>
                                    <figure class="border-radius-10">
                                        <img src="{{ URL::asset('frontend/img/shop/product-16-7.jpg') }}" alt="product image">
                                    </figure>
                                </div>
                                
                                <div class="slider-nav-thumbnails pl-15 pr-15">
                                    <div><img src="{{ URL::asset('frontend/img/shop/thumbnail-3.jpg') }}" alt="product image"></div>
                                    <div><img src="{{ URL::asset('frontend/img/shop/thumbnail-4.jpg') }}" alt="product image"></div>
                                    <div><img src="{{ URL::asset('frontend/img/shop/thumbnail-5.jpg') }}" alt="product image"></div>
                                    <div><img src="{{ URL::asset('frontend/img/shop/thumbnail-6.jpg') }}" alt="product image"></div>
                                    <div><img src="{{ URL::asset('frontend/img/shop/thumbnail-7.jpg') }}" alt="product image"></div>
                                    <div><img src="{{ URL::asset('frontend/img/shop/thumbnail-8.jpg') }}" alt="product image"></div>
                                    <div><img src="{{ URL::asset('frontend/img/shop/thumbnail-9.jpg') }}" alt="product image"></div>
                                </div>
                            </div>
                            
                            <div class="social-icons single-share">
                                <ul class="text-grey-5 d-inline-block">
                                    <li><strong class="mr-10">Share this:</strong></li>
                                    <li class="social-facebook"><a href="#"><img src="{{ URL::asset('frontend/img/theme/icons/icon-facebook.svg') }}" alt=""></a></li>
                                    <li class="social-twitter"> <a href="#"><img src="{{ URL::asset('frontend/img/theme/icons/icon-twitter.svg') }}" alt=""></a></li>
                                    <li class="social-instagram"><a href="#"><img src="{{ URL::asset('frontend/img/theme/icons/icon-instagram.svg') }}" alt=""></a></li>
                                    <li class="social-linkedin"><a href="#"><img src="{{ URL::asset('frontend/img/theme/icons/icon-pinterest.svg') }}" alt=""></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12 col-xs-12">
                            <div class="detail-info">
                                <h3 class="title-detail mt-30">Colorful Pattern Shirts HD450</h3>
                                <div class="product-detail-rating">
                                    <div class="pro-details-brand">
                                        <span> Brands: <a href="#">Bootstrap</a></span>
                                    </div>
                                    <div class="product-rate-cover text-end">
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width:90%">
                                            </div>
                                        </div>
                                        <span class="font-small ml-5 text-muted"> (25 reviews)</span>
                                    </div>
                                </div>
                                <div class="clearfix product-price-cover">
                                    <div class="product-price primary-color float-left">
                                        <ins><span class="text-brand">$120.00</span></ins>
                                        <ins><span class="old-price font-md ml-15">$200.00</span></ins>
                                        <span class="save-price  font-md color3 ml-15">25% Off</span>
                                    </div>
                                </div>
                                <div class="bt-1 border-color-1 mt-15 mb-15"></div>
                                <div class="short-desc mb-30">
                                    <p class="font-sm">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Aliquam rem officia, corrupti reiciendis minima nisi modi,!</p>
                                </div>

                                <div class="attr-detail attr-color mb-15">
                                    <strong class="mr-10">Color</strong>
                                    <ul class="list-filter color-filter">
                                        <li><a href="#" data-color="Red"><span class="product-color-red"></span></a></li>
                                        <li><a href="#" data-color="Yellow"><span class="product-color-yellow"></span></a></li>
                                        <li class="active"><a href="#" data-color="White"><span class="product-color-white"></span></a></li>
                                        <li><a href="#" data-color="Orange"><span class="product-color-orange"></span></a></li>
                                        <li><a href="#" data-color="Cyan"><span class="product-color-cyan"></span></a></li>
                                        <li><a href="#" data-color="Green"><span class="product-color-green"></span></a></li>
                                        <li><a href="#" data-color="Purple"><span class="product-color-purple"></span></a></li>
                                    </ul>
                                </div>
                                <div class="attr-detail attr-size">
                                    <strong class="mr-10">Size</strong>
                                    <ul class="list-filter size-filter font-small">
                                        <li><a href="#">S</a></li>
                                        <li class="active"><a href="#">M</a></li>
                                        <li><a href="#">L</a></li>
                                        <li><a href="#">XL</a></li>
                                        <li><a href="#">XXL</a></li>
                                    </ul>
                                </div>
                                <div class="bt-1 border-color-1 mt-30 mb-30"></div>
                                <div class="detail-extralink">
                                    <div class="detail-qty border radius">
                                        <a href="#" class="qty-down"><i class="fi-rs-angle-small-down"></i></a>
                                        <span class="qty-val">1</span>
                                        <a href="#" class="qty-up"><i class="fi-rs-angle-small-up"></i></a>
                                    </div>
                                    <div class="product-extra-link2">
                                        <button type="submit" class="button button-add-to-cart">Add to cart</button>
                                        <a aria-label="Add To Wishlist" class="action-btn hover-up" href="#"><i class="fi-rs-heart"></i></a>
                                        <a aria-label="Compare" class="action-btn hover-up" href="#"><i class="fi-rs-shuffle"></i></a>
                                    </div>
                                </div>
                                <ul class="product-meta font-xs color-grey mt-50">
                                    <li class="mb-5">SKU: <a href="#">FWM15VKT</a></li>
                                    <li class="mb-5">Tags: <a href="#" rel="tag">Cloth</a>, <a href="#" rel="tag">Women</a>, <a href="#" rel="tag">Dress</a> </li>
                                    <li>Availability:<span class="in-stock text-success ml-5">8 Items In Stock</span></li>
                                </ul>
                            </div>
                            
                        </div>
                    </div>
                </div>
        </div>
        </div>
    </div> -->

    <div class="modal fade" id="changeAddressModal" tabindex="-1" aria-labelledby="changeAddressModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
        <div class="modal-content">
                
                <div class="modal-header">
                <h5 class="modal-title">Choose <span class="address-type"></span> Address</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="addresses mt-5">
                    
                    </div>
                </div>
        </div>
        </div>
    </div>


    <div class="modal fade" id="addressModal" tabindex="-1" aria-labelledby="addressModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
        <div class="modal-content">
                
                <div class="modal-header">
                <h5 class="modal-title">Add/Edit <span class="address-type"></span> Address</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                     
                <div class="modal-body">
                    <div class="">

                    <div class="print-error-msg">
                        <ul>

                        </ul>
                    </div>
                        
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label>First Name <span class="required">*</span></label>
                                    <input  class="form-control square {{ $errors->has('first_name') ? ' is-invalid' : '' }}" required name="first_name" type="text" value="@if(old('first_name')!=null){{old('first_name')}}@elseif(!empty($address->first_name)){{$address->first_name}}@endif">
                                    @if($errors->has('first_name'))
                                        <div class="invalid-feedback">
                                            <div>{{ $errors->first('first_name') }}</div>
                                        </div>
                                    @endif
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Last Name <span class="required">*</span></label>
                                    <input class="form-control square {{ $errors->has('last_name') ? ' is-invalid' : '' }}" required name="last_name" type="text" value="@if(old('last_name')!=null){{old('last_name')}}@elseif(!empty($address->last_name)){{$address->last_name}}@endif">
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
                                    <input  class="form-control square {{ $errors->has('email') ? ' is-invalid' : '' }}" required name="email" type="email" value="@if(old('email')!=null){{old('email')}}@elseif(!empty($address->email)){{$address->email}}@endif">
                                    @if($errors->has('email'))
                                        <div class="invalid-feedback">
                                            <div>{{ $errors->first('email') }}</div>
                                        </div>
                                    @endif
                                </div> --}}
                                <div class="form-group col-md-12">
                                    <label>Phone <span class="required">*</span></label>
                                        <div class="input-group mb-3">
                                            <span class="input-group-text font-xs" >+@if(!empty($config['country_code'])){{$config['country_code']}}@endif</span>
                                            <input  class="form-control square {{ $errors->has('phone') ? ' is-invalid' : '' }} only-numbers" required name="phone" type="text" maxlength="10" value="@if(old('phone')!=null){{old('phone')}}@elseif(!empty($address->phone)){{$address->phone}}@endif">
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
                                        <input  class="form-control square {{ $errors->has('apartment') ? ' is-invalid' : '' }}" required name="apartment" type="text" value="@if(old('apartment')!=null){{old('apartment')}}@elseif(!empty($address->apartment)){{$address->apartment}}@endif">
                                        @if($errors->has('apartment'))
                                            <div class="invalid-feedback">
                                                <div>{{ $errors->first('apartment') }}</div>
                                            </div>
                                        @endif
                                    </div>
                                    {{-- 
                                    <div class="form-group col-md-6">
                                        <label>Street <span class="required">*</span></label>
                                        <input  class="form-control square {{ $errors->has('street') ? ' is-invalid' : '' }}" required name="street" type="text" value="@if(old('street')!=null){{old('street')}}@elseif(!empty($address->street)){{$address->street}}@endif">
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
                                        <input  class="form-control square {{ $errors->has('city') ? ' is-invalid' : '' }}" required name="city" type="text" value="@if(old('city')!=null){{old('city')}}@elseif(!empty($address->city)){{$address->city}}@endif">
                                        @if($errors->has('city'))
                                            <div class="invalid-feedback">
                                                <div>{{ $errors->first('city') }}</div>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>State <span class="required">*</span></label>
                                        <input  class="form-control square {{ $errors->has('state') ? ' is-invalid' : '' }}" required name="state" type="text" value="@if(old('state')!=null){{old('state')}}@elseif(!empty($address->state)){{$address->state}}@endif">
                                        @if($errors->has('state'))
                                            <div class="invalid-feedback">
                                                <div>{{ $errors->first('state') }}</div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label>Postal <span class="required">*</span></label>
                                        <input  class="form-control square {{ $errors->has('postal') ? ' is-invalid' : '' }} only-numbers" required name="postal" type="text" value="@if(old('postal')!=null){{old('postal')}}@elseif(!empty($address->postal)){{$address->postal}}@endif">
                                        @if($errors->has('postal'))
                                            <div class="invalid-feedback">
                                                <div>{{ $errors->first('postal') }}</div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                {{-- <div class="row">
                                    <div class="form-group col-md-6">
                                        <label>Country <span class="required">*</span></label>
                                        <input  class="form-control square {{ $errors->has('country') ? ' is-invalid' : '' }}" required name="country" type="text" value="@if(old('country')!=null){{old('country')}}@elseif(!empty($address->country)){{$address->country}}@endif">
                                        @if($errors->has('country'))
                                            <div class="invalid-feedback">
                                                <div>{{ $errors->first('country') }}</div>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Postal <span class="required">*</span></label>
                                        <input  class="form-control square {{ $errors->has('postal') ? ' is-invalid' : '' }} only-numbers" required name="postal" type="text" value="@if(old('postal')!=null){{old('postal')}}@elseif(!empty($address->postal)){{$address->postal}}@endif">
                                        @if($errors->has('postal'))
                                            <div class="invalid-feedback">
                                                <div>{{ $errors->first('postal') }}</div>
                                            </div>
                                        @endif
                                    </div>
                                </div> --}}
                                {{-- <div class="form-group">
                                    <div class="custome-checkbox">
                                        <input class="form-check-input {{ $errors->has('privacy') ? ' is-invalid' : '' }}" type="checkbox" name="privacy" id="default" @if(old('default')) checked @endif>
                                        <label class="form-check-label" for="default"><span>Default address</span></label>
                                        @if($errors->has('default'))
                                            <div class="invalid-feedback">
                                                <div>{{ $errors->first('default') }}</div>
                                            </div>
                                        @endif
                                    </div>
                                </div> --}}
                                
                            </div>
                            <input type="hidden" name="id" value="@if(!empty($address->id)){{$address->id}}@endif">
                    </div>
                    </div>
                    <div class="modal-footer">
                        
                        <div class="col-md-12">
                            <button class="btn btn-fill-out submit" name="submit" value="Submit" id="save-address">Save</button>
                        </div>
                    </div>
                    
                
        </div>
        </div>
    </div>
