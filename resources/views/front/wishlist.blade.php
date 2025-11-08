@extends('front.layouts.app')

@section('content')


<main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{route('home')}}" rel="nofollow">Home</a>
                    <span></span> Wishlist
                </div>
            </div>
        </div>
        <section class="mt-50 mb-50">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        @if(count($wishlist) > 0)
                        <div class="table-responsive">
                            <table class="table shopping-summery text-center">
                                <thead>
                                    <tr class="main-heading">
                                        <th scope="col" colspan="2">Product</th>
                                        <th scope="col">Price</th>
                                        <!-- <th scope="col">Stock Status</th> -->
                                        <th scope="col">Action</th>
                                        <th scope="col">Remove</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($wishlist as $wishlistSingle)

                                        <tr>
                                            <td class="image product-thumbnail">
                                            @if($wishlistSingle->is_variant && $wishlistSingle->attribute)
                                                <img src="{{ asset('storage/products/') }}/{{$wishlistSingle->product_id}}/{{$wishlistSingle->attribute->image}}" alt="{{$wishlistSingle->name}}">
                                            @else
                                                <img src="{{ asset('storage/products/') }}/{{$wishlistSingle->product_id}}/{{$wishlistSingle->image}}" alt="{{$wishlistSingle->name}}">    
                                            @endif
                                            </td>
                                            <td class="product-des product-name">
                                                <h5 class="product-name"><a href="{{route('product', $wishlistSingle->slug)}}">{{$wishlistSingle->name}}</a></h5>
                                                <!-- <p class="font-xs">Maboriosam in a tonto nesciung eget<br> distingy magndapibus.
                                                </p> -->

                                                @if($wishlistSingle->is_variant && $wishlistSingle->attribute)
                                                    @if(isset($wishlistSingle->attribute->details))
                                                        <p class="">
                                                            @foreach($wishlistSingle->attribute->details as $detail)
                                                                <span class="badge text-dark ps-0 pe-1">{{$detail->attribute_name}}: {{$detail->attribute_option_name}}</span>
                                                            @endforeach
                                                        </p>
                                                    @endif
                                                @endif
                                                
                                            </td>
                                            <td class="price" data-title="Price"><span>{{$wishlistSingle->productPriceShow()}} </span></td>
                                            <!-- <td class="text-center" data-title="Stock">
                                                <span class="color3 font-weight-bold">In Stock</span>
                                            </td> -->
                                            <td class="text-right" data-title="Cart">
                                                <button class="btn btn-sm add-cart" data-key="{{$wishlistSingle->slug}}" data-attribute="{{$wishlistSingle->product_attribute_id}}" data-page="wishlist"><i class="fi-rs-shopping-bag mr-5"></i>Add to cart</button>
                                            </td>
                                            <td class="action" data-title="Remove"><a class="remove-wishlist" data-key="{{$wishlistSingle->slug}}" data-attribute="{{$wishlistSingle->product_attribute_id}}"><i class="fi-rs-trash"></i></a></td>
                                        </tr>
                                        
                                    @endforeach
                                   
                                    <!-- <tr>
                                        <td class="image"><img src="assets/imgs/shop/product-3-1.jpg" alt="#"></td>
                                        <td class="product-des">
                                            <h5 class="product-name"><a href="#">Amazon Brand - Daily Ritual Women's Jersey </a></h5>
                                            <p class="font-xs">Erat amet et et amet diam et et.<br> Justo amet at dolore
                                            </p>
                                        </td>
                                        <td class="price" data-title="Price"><span>$62.00 </span></td>
                                        <td class="text-center" data-title="Stock">
                                            <span class="text-danger font-weight-bold">Out of stock</span>
                                        </td>
                                        <td class="text-right" data-title="Cart">
                                            <button class="btn btn-sm btn-secondary"><i class="fi-rs-headset mr-5"></i>Contact Us</button>
                                        </td>
                                        <td class="action" data-title="Remove"><a href="#"><i class="fi-rs-trash"></i></a></td>
                                    </tr> -->
                                </tbody>
                            </table>
                        </div>
                        @else
                            <div class="col-12 text-center">
                                <p class="my-3"><i class="fi-rs-heart mr-10"></i> Wishlist is Empty</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    </main>

        
@endsection