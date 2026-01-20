<?php
return [
    'ADMIN_PAGE_RECORDS' => 10,
    'FRONT_PAGE_RECORDS' => 15,
    'ESDMANAGEMENT_URL' => 'http://localhost/esdmanagement/api/',
    'ESDMANAGEMENT_KEY' => 'ELT!@#$123ESD',
    'ESD_API_KEY' => '12345ABC',
    'STATUSES' => [
        1 =>  'Active',
        0 =>  'In-active'
    ],
    'ORDER_TYPE' => [
        'Distributor',
        'Commercial',
        'Personal'
    ],
    
    'ORDER_TYPE_SELECTED' => 'Personal',

    'ORDER_STATUSES' => [
        'Successful',
        'Shipped',
        'Delivered',
        'Pending',
        'Cancelled',
        'Payment Refunded',
        'Order Returned'
    ],
    
    'ENQUIRY_STATUSES' => [
        'Successful',
        'Shipped',
        'Delivered',
        'Pending',
        'Cancelled',
        'Payment Refunded',
        'Order Returned'
    ],



    'BUSINESS' => [
        'name' => 'ESD',
        'gst' => '03AEZPM8731P1ZJ',
        'timings_weekdays' => '09:00 AM to 10:00 PM',
        'timings_weekend' => '09:00 AM to 10:00 PM',
    ],

    'CONTACT' => [
        'country_code' => '91',
        'phone' => ['80761-75482', '83686-76359'],
        'whatsapp' => 'https://wa.me/918076175482',
        'whatsapp_number' => '+91-80761-75482',    // with prefix like +91
        'email' => 'sales@electronicssalesdelhi.com',
    ],

    // this array is for sending emails
    'EMAIL' => [
        'from' => 'support@electronicssalesdelhi.com',
        'contact' => 'sales@electronicssalesdelhi.com',
        //'send' => ['sales@beautyindia.com', 'akashmadaan14@gmail.com'],
        //'send' => ['singhashu95@gmail.com', 'deepsingh9015@gmail.com'],
        'send' => 'sales@electronicssalesdelhi.com',
    ],
    // this array is for sending emails

    

    'ADDRESS' => [
        'apartment'=> 'B-1,',
        'street'=> 'SS Rana Road,',
        'locality'=> 'Gopal Nagar,',
        'city'=> 'Azadpur,',
        'state'=> 'Delhi',
        'postcode'=> '110033',
        'country'=> 'India',
        'map_link'=> '#',
        'return_address' => 'B-1, SS Rana Road, Gopal Nagar, Azadpur, Delhi-110033',
    ],

    'SOCIAL' => [
        'facebook'=> 'https://www.facebook.com/electronicsalesdelhi',
        'instagram'=> 'https://www.instagram.com/electronicsalesdelhi',
        'twitter'=> '#',
        'pinterest'=> '#',
        'youtube'=> '#',
    ],

    'CONFIG' => [
        'currency_sign' => '₹',
        'currency_iso_code' => 'INR',
        'shipping_charges' => 0,
        'country' => 'IN',  // add iso code here, refer countries table
        'coupon' => false,
        'product_services' => false,
        'product_addon' => false,
        'local_pickup' => false,
        'seo_title' => 'Electronics Sales Delhi',
        'seo_description' => 'Description',
        'seo_keywords' => 'Ecommerce, products, online shop, best products',
        // 'light_logo' => asset('frontend/img/theme/logo.png'),
        // 'dark_logo' => asset('frontend/img/theme/logo.png'),
        'light_logo' => 'frontend/img/theme/logo.png',
        'dark_logo' => 'frontend/img/theme/logo.png',
        'favicon' => 'frontend/img/theme/favicon.ico', // to do
        'default_product_image' => 'frontend/img/default_product.png',
        'is_enquiry_website' => false,
        'reviews' => false,
    ],

    'PAYMENTS' => [
        'cash_on_delivery' => false,
        'instamojo' => false,
        'paypal' => false,
        'stripe_card' => false,
    ],

    'MONTHS' => [
        '01' => 'January',
        '02' => 'Feburary',
        '03' => 'March',
        '04' => 'April',
        '05' => 'May',
        '06' => 'June',
        '07' => 'July',
        '08' => 'August',
        '09' => 'September',
        '10' => 'October',
        '11' => 'November',
        '12' => 'December',
    ],

];
