<ul class="nav flex-column" role="tablist">
    <li class="nav-item">
        <a class="nav-link {{ request()->is('profile') ? 'active' : '' }}" href="{{route('profile')}}" ><i class="fi-rs-settings-sliders mr-10"></i>Profile</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->is('change-password') ? 'active' : '' }}" href="{{route('change.password')}}" ><i class="fi-rs-key mr-10"></i>Change Password</a>
    </li>
    
    @php
        $isEnquiryWebsite = Helper::getWebsiteConfig('is_enquiry_website');
    @endphp
    @if($isEnquiryWebsite['is_enquiry_website'])
        <li class="nav-item">
            <a class="nav-link {{ (request()->is('enquiries') || request()->is('enquiry') || request()->is('enquiry/*')) ? 'active' : '' }}" href="{{route('enquiries')}}"><i class="fi-rs-shopping-bag mr-10"></i>Enquiries</a>
        </li>
    @else
        <li class="nav-item">
            <a class="nav-link {{ (request()->is('orders') || request()->is('order') || request()->is('order/*')) ? 'active' : '' }}" href="{{route('orders')}}"><i class="fi-rs-shopping-bag mr-10"></i>Orders</a>
        </li>
    @endif

    <!-- <li class="nav-item">
        <a class="nav-link" id="track-orders-tab" data-bs-toggle="tab" href="#track-orders" role="tab" aria-controls="track-orders" aria-selected="false"><i class="fi-rs-shopping-cart-check mr-10"></i>Track Your Order</a>
    </li> -->
    <li class="nav-item">
        <a class="nav-link {{ (request()->is('addresses') || request()->is('address') || request()->is('address/*')) ? 'active' : '' }}" href="{{route('addresses')}}"><i class="fi-rs-marker mr-10"></i>My Addresses</a>
    </li>
    <!-- <li class="nav-item">
        <a class="nav-link" id="account-detail-tab" data-bs-toggle="tab" href="#account-detail" role="tab" aria-controls="account-detail" aria-selected="true"><i class="fi-rs-user mr-10"></i>Account details</a>
    </li> -->
    <li class="nav-item">
        <a class="nav-link" href="{{route('logout')}}"><i class="fi-rs-sign-out mr-10"></i>Logout</a>
    </li>
</ul>
                        