@if(count($addresses) > 0)
                            
    @if(count((array)$addressBilling) > 0)
        
        <div class="row">
        
            <div class="col-lg-6">
                <div class="mb-10">
                    <h4>Billing Details</h4>
                </div>
                <div class="card mb-3">
                    <div class="card-header">
                        

                        <div class="d-flex justify-content-between">
                            <h5 class="mb-0">{{$addressBilling->first_name}} {{$addressBilling->last_name}}</h5>
                            <a class="btn btn-sm btn-fill-out change-address" data-type="billing" >Change Billing</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <address>
                        @if($addressBilling->company_name != null)
                        <strong>Company:</strong> {{$addressBilling->company_name}},<br>
                        @endif
                        {{-- <strong>Email:</strong> {{$addressBilling->email}} <br> --}}
                        <strong>Phone:</strong> +{{$addressBilling->country_code}}-{{$addressBilling->phone}} <br>    
                        {{$addressBilling->apartment}} {{$addressBilling->street}}<br> 
                            {{$addressBilling->city}}, {{$addressBilling->state}}, {{$addressBilling->postal}}</address>
                        <p>{{$addressBilling->country}}</p>
                        
                    </div>
                </div>
            </div>

            <div class="col-lg-6">

                <div id="shipping-user-address">

                    @if(count((array)$addressShipping) > 0)
                        <div class="mb-10">
                            <h4>Shipping Details</h4>
                        </div>
                    @endif
                    
                    <div class="card mb-3">
                        <div class="card-header">
                            <div class="d-flex justify-content-between">
                                <h5 class="mb-0">{{$addressShipping->first_name}} {{$addressShipping->last_name}}</h5>
                                <a class="btn btn-sm btn-fill-out change-address" data-type="shipping">Change Shipping</a>
                            </div>
                            
                            
                        </div>
                        <div class="card-body">
                            <address>
                            @if($addressShipping->company_name != null)
                            <strong>Company:</strong> {{$addressShipping->company_name}},<br>
                            @endif
                            {{-- <strong>Email:</strong> {{$addressShipping->email}} <br> --}}
                            <strong>Phone:</strong> +{{$addressShipping->country_code}}-{{$addressShipping->phone}} <br>    
                            {{$addressShipping->apartment}} {{$addressShipping->street}}<br> 
                                {{$addressShipping->city}}, {{$addressShipping->state}}, {{$addressShipping->postal}}</address>
                            <p>{{$addressShipping->country}}</p>
                            
                        </div>
                    </div>
                </div>
                
            </div>
        
        </div>
    @endif

@else
<div class="form-group">
    <!-- <a class="btn btn-fill-out" href="{{route('address')}}">Add Address</a> -->
    <a class="btn btn-fill-out" id="add-address-modal">Add Address</a>
</div>
@endif