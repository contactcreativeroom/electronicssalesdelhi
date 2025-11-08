<div class="table-responsive">
    <table class="table shopping-summery text-center clean">
        <thead>
            <tr class="main-heading">
                <th scope="col">Image</th>
                <th scope="col">Name</th>
                <th scope="col">Price</th>
                <th scope="col">Quantity</th>
                <th scope="col">Subtotal</th>
                <th scope="col">Remove</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cart as $cartSingle)
            
                <tr>
                    <td class="image product-thumbnail">
                        @if($cartSingle->is_variant && $cartSingle->attribute)
                            <img src="{{ asset('storage/products/') }}/{{$cartSingle->product_id}}/{{$cartSingle->attribute->image}}" alt="{{$cartSingle->name}}">
                        @else
                            <img src="{{ asset('storage/products/') }}/{{$cartSingle->product_id}}/{{$cartSingle->image}}" alt="{{$cartSingle->name}}">    
                        @endif
                    </td>
                    <td class="product-des product-name">
                        <h5 class="product-name"><a href="{{route('product',$cartSingle->slug)}}">{{$cartSingle->name}}</a>
                        </h5>
                        
                        <!-- <p class="font-xs">{{$cartSingle->short_description}}</p> -->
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
                    <td class="price" data-title="Price">
                        <span>{{$cartSingle->productPriceShow()}}  
                        @if($cartSingle->is_tax_included)
                            <small class="font-xxs">({{$cartSingle->tax}}% incl.)</small>
                        @endif
                        </span>
                    </td>
                    <td class="text-center" data-title="Stock">
                        <div class="detail-qty border radius  m-auto">
                            <a class="qty-down update-cart" data-key="{{$cartSingle->slug}}"><i class="fi-rs-angle-small-down"></i></a>
                            <span class="qty-val">{{$cartSingle->quantity}}</span>
                            <a class="qty-up update-cart"  data-key="{{$cartSingle->slug}}" data-stock="@if(!$cartSingle->is_variant){{$cartSingle->stock}}@endif"><i class="fi-rs-angle-small-up"></i></a>
                        </div>
                    </td>
                    <td class="text-right" data-title="Cart">
                        <span>{{$cartSingle->productQuantityPriceShow()}} </span>
                    </td>
                    <input type="hidden" name="product_attribute" value="{{$cartSingle->product_attribute_id}}" />
                    <td class="action" data-title="Remove"><a href="#" class="text-muted delete-cart" data-key="{{$cartSingle->slug}}"><i class="fi-rs-trash"></i></a></td>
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
                            <tr class="service-row">
                                <td colspan="6">
                                    <div class="d-flex align-items-center">
                                        <div class="">
                                            <img class="btn-shadow-brand hover-up border-radius-5 bg-brand-muted" src="{{ asset('storage/product-services/') }}/{{$service->id}}/{{$service->image}}" alt="">
                                        </div>
                                        <div class="pl-10">
                                            <h5 class="mb-5 fw-500">
                                                {{$service->name}}
                                            </h5>
                                            <p>Price: {{$service->getPrice()}}</p>
                                            <p class="font-sm text-grey-5">{{$service->summary}}</p>
                                            <!-- <p class="text-grey-3">{{$service->description}}</p> -->

                                        </div>
                                        <div class="pl-10 align-self-center">
                                            @if($alreadyService)
                                                <button class="button btn-sm p-2 service  remove-service" data-key="{{$cartSingle->slug}}" data-service="{{$service->slug}}">Remove Service</button>
                                            @else
                                                <button class="button btn-sm p-2 service add-service" data-key="{{$cartSingle->slug}}" data-service="{{$service->slug}}">Add Service</button>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach

                    @endif
                @endif

            @endforeach
            
            <tr>
                <td colspan="6" class="text-end">
                    <a href="#" class="text-muted empty-cart"> <i class="fi-rs-cross-small"></i> Clear Cart</a>
                </td>
            </tr>
        </tbody>
    </table>
</div>