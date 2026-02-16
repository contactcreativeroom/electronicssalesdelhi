<?php

use App\Http\Controllers\Front\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/linkstorage', function () {
    Artisan::call('storage:link');
});

Route::get('/', 'Front\HomeController@index')->name('home');
Route::get('home', 'Front\HomeController@index')->name('home');
Route::get('about', 'Front\HomeController@about')->name('about');
Route::get('categories', 'Front\HomeController@categories')->name('categories');
Route::get('categories/{slug}', 'Front\HomeController@categories')->name('category');
Route::get('products', 'Front\HomeController@categories')->name('products');
Route::get('product/{slug}', 'Front\HomeController@product')->name('product');
Route::match(['get','post'], 'contact', 'Front\HomeController@contact')->name('contact');
Route::get('blog-category', 'Front\HomeController@blogCategory')->name('blog.category');
Route::get('blog', 'Front\HomeController@blogs')->name('blogs');
Route::get('blog-single/{slug}', 'Front\HomeController@blog')->name('blog');

Route::get('videos', 'Front\HomeController@videos')->name('videos');

Route::post('select-attribute', 'Front\HomeController@selectAttribute')->name('select.attribute');  
Route::get('tab-products', 'Front\HomeController@tabProducts')->name('tab.products');  


Route::get('demo', 'Front\HomeController@demo')->name('demo');

Route::get('/cart','Front\CartController@cart')->name('cart');


// Route::get('/wishlist','Front\CartController@wishlist')->name('demo');
// Route::post('/add-wishlist','Front\CartController@addWishlist')->name('demo');
// Route::post('/remove-wishlist','Front\CartController@removeWishlist')->name('demo');

Route::post('/add-cart','Front\CartController@addCart')->name('add.cart');
Route::post('/delete-cart','Front\CartController@deleteCart')->name('delete.cart');
Route::post('/empty-cart','Front\CartController@emptyCart')->name('empty.cart');
Route::post('/update-cart','Front\CartController@updateCart')->name('update.cart');
//Route::post('/remove-cart','Front\CartController@removeCart')->name('remove.cart');
Route::post('/cart-details','Front\CartController@cartDetails')->name('cart.details');

Route::post('/add-service','Front\CartController@addService')->name('add.service' );
Route::post('/remove-service','Front\CartController@removeService')->name('remove.service' );

Route::post('/apply-coupon','Front\CartController@applyCoupon')->name('apply.coupon');
Route::post('/remove-coupon','Front\CartController@removeCoupon')->name('remove.coupon');

Route::match(['get','post'],'checkout','Front\CheckoutController@checkout')->name('checkout');


Route::get('/instamojo-redirect', 'Front\CheckoutController@instamojoRedirect')->name('instamojo.redirect');
Route::get('/paypal-redirect', 'Front\CheckoutController@paypalRedirect')->name('paypal.redirect');


Route::match(['get','post'], 'checkout-stripe-card/{order_id}','Front\CheckoutController@checkoutStripeCard')->name('stripe.checkout');

Route::get('order-placed', 'Front\HomeController@orderPlaced')->name('order.placed');
//Route::get('failure', 'Front\HomeController@failure')->name('failure');

Route::get('enquiry-placed', 'Front\HomeController@enquiryPlaced')->name('enquiry.placed');


Route::post('/add-wishlist','Front\HomeController@addWishlist')->name('add.wishlist');
Route::post('/remove-wishlist','Front\HomeController@removeWishlist')->name('remove.wishlist');
Route::get('/wishlist','Front\HomeController@wishlist')->name('wishlist');
Route::post('/wishlist-details','Front\HomeController@wishlistDetails')->name('wishlist.details');

Route::get('/page/{slug}','Front\HomeController@page')->name('page');

Route::post('/subscribe','Front\HomeController@subscribe')->name('subscribe');

Route::match(['get','post'],'/search','Front\HomeController@search');


Route::post('/review','Front\HomeController@review')->name('review');


Route::match(['get','post'],'/register', 'Front\AuthController@register')->name('register');
Route::match(['get','post'],'/login', 'Front\AuthController@login')->name('login');


Route::get('/terms','Front\HomeController@terms')->name('terms');

Route::match(['get','post'], '/forgot-password', 'Front\HomeController@forgotPassword')->name('forgot.password');
Route::match(['get','post'], '/password-reset/{token}', 'Front\HomeController@passwordReset')->name('password.reset');


Route::get('/demo','Front\HomeController@demo')->name('demo');

Route::post('/compare/add', [HomeController::class, 'addCompare'])->name('compare.add');
Route::get('/compare', [HomeController::class, 'viewCompare'])->name('compare.view');
Route::post('/compare/remove/', [HomeController::class, 'removeCompare'])->name('compare.remove');
Route::get('/compare/same-category-products', [HomeController::class, 'getSameCategoryProducts'])->name('compare.same.category.products');


Route::group(['middleware' => ['auth']], function () {

    Route::match(['get','post'], 'profile', 'Front\ProfileController@profile')->name('profile');
    Route::match(['get','post'], 'change-password', 'Front\ProfileController@changePassword')->name('change.password');
    Route::get('addresses', 'Front\ProfileController@addresses')->name('addresses');
    Route::match(['get','post'], 'address', 'Front\ProfileController@address')->name('address');
    Route::get('address/{id}', 'Front\ProfileController@addressEdit')->name('address.edit');

    Route::get('fetch-addresses', 'Front\ProfileController@fetchAddresses')->name('fetch.addresses');
    Route::get('select-address', 'Front\ProfileController@selectAddress')->name('select.address');
    Route::get('set-default-address', 'Front\ProfileController@setDefaultAddress')->name('set.default.address');
    
    // Route::get('/email/verify', function () {
    //     return view('auth.verify-email');
    // })->name('verification.notice');
 
    Route::get('/email/verify/{id}/{hash}', 'Front\ProfileController@verificationVerify')
    // ->middleware(['auth', 'signed'])
    ->name('verification.verify');

    Route::post('/email/verification-notification', 'Front\ProfileController@verificationNotification')->name('verification.send');

    Route::get('orders', 'Front\ProfileController@orders')->name('orders');
    Route::get('order/{order_unique_id}', 'Front\ProfileController@order')->name('order');
    
    Route::get('enquiries', 'Front\ProfileController@enquiries')->name('enquiries');
    Route::get('enquiry/{enquiry_unique_id}', 'Front\ProfileController@enquiry')->name('enquiry');

    // Route::get('/profile/orders', [HomeLoginController::class,'profileOrders']);
    // Route::get('/profile/order/{id}', [HomeLoginController::class,'profileOrder']);
    // Route::get('/profile/addresses', [HomeLoginController::class,'profileAddresses']);
    // Route::get('/profile/address', [HomeLoginController::class,'profileAddress']);
    // Route::get('/profile/address/{id}', [HomeLoginController::class,'profileAddress']);
    // Route::post('post-address', [HomeLoginController::class,'postAddress']);
    // Route::post('default-address', [HomeLoginController::class,'defaultAddress']);
    // Route::post('billing-address', [HomeLoginController::class,'billingAddress']);
    // Route::post('shipping-address', [HomeLoginController::class,'shippingAddress']);
    // Route::get('/profile/password', [HomeLoginController::class,'profilePassword']);
    // Route::post('update-password', [HomeLoginController::class,'updatePassword']);

    
    Route::get('/logout', 'Front\AuthController@logout')->name('logout');

});





Route::group( [ 'prefix' => 'admin' ], function(){

    Route::get('/', 'Admin\AdminController@index')->name('admin');

    Route::match(['get','post'], '/forgot-password', 'Admin\AdminController@forgotPassword')->name('admin.forgot.password');
    Route::match(['get','post'], '/recover-password/{token}', 'Admin\AdminController@recoverPassword')->name('admin.recover.password');
    
		
    Route::match(['get','post'],'/login', 'Admin\AuthController@login')->name('admin.login');


    Route::group(['middleware' => ['admin']], function () {
        
        Route::get('/dashboard', 'Admin\AdminController@index')->name('admin.dashboard');
        Route::get('/logout', 'Admin\AdminController@logout')->name('admin.logout');

        Route::match(['get','post'],'/profile', 'Admin\AdminController@profile')->name('admin.profile');
        Route::match(['get','post'],'/change-password', 'Admin\AdminController@changePassword')->name('admin.profile.change.password');


        Route::get('products', 'Admin\ProductController@list')->name('admin.products');
        Route::get('product', 'Admin\ProductController@add')->name('admin.product');
        Route::get('product/{id}', 'Admin\ProductController@edit')->name('admin.product.edit');
        Route::post('product-post-data', 'Admin\ProductController@postData')->name('admin.product.post');
        Route::get('product-delete-data/{id}', 'Admin\ProductController@delete')->name('admin.product.delete');
        Route::get('fetch-esd-product', 'Admin\ProductController@fetchEsdProduct')->name('admin.fetch.esd.product');

        Route::get('filter-products', 'Admin\ProductController@filter')->name('admin.product.filter');

        Route::get('delete-product-gallery/{product_id}/{id}', 'Admin\ProductController@deleteProductGallery')->name('admin.delete.product.gallery');

        Route::post('delete-product-specification', 'Admin\ProductController@deleteProductSpecification')->name('admin.delete.product.specification');

        Route::get('products-export', 'Admin\ProductController@export')->name('admin.products.export');

        Route::get('attribute-combinations', 'Admin\ProductController@attributeCombinations')->name('admin.attribute.combinations');
        Route::get('attribute-custom-combinations', 'Admin\ProductController@attributeCustomCombinations')->name('admin.attribute.combinations');

        Route::get('categories', 'Admin\CategoryController@list')->name('admin.categories');
        Route::get('category', 'Admin\CategoryController@add')->name('admin.category');
        Route::get('category/{id}', 'Admin\CategoryController@edit')->name('admin.category.edit');
        Route::post('category-post-data', 'Admin\CategoryController@postData')->name('admin.category.post');
        Route::get('category-delete/{id}', 'Admin\CategoryController@delete')->name('admin.category.delete');

        Route::get('attributes', 'Admin\AttributeController@list')->name('admin.attributes');
        Route::get('attribute', 'Admin\AttributeController@add')->name('admin.attribute');
        Route::get('attribute/{id}', 'Admin\AttributeController@edit')->name('admin.attribute.edit');
        Route::post('attribute-post-data', 'Admin\AttributeController@postData')->name('admin.attribute.post');
        Route::get('attribute-delete/{id}', 'Admin\AttributeController@delete')->name('admin.attribute.delete');

        Route::post('delete-attribute-option', 'Admin\AttributeController@deleteAttributeOption')->name('admin.delete.attribute.option');

        Route::get('colors', 'Admin\ColorController@list')->name('admin.colors');
        Route::get('color', 'Admin\ColorController@add')->name('admin.color');
        Route::get('color/{id}', 'Admin\ColorController@edit')->name('admin.color.edit');
        Route::post('color-post-data', 'Admin\ColorController@postData')->name('admin.color.post');
        Route::get('color-delete/{id}', 'Admin\ColorController@delete')->name('admin.color.delete');
        
        Route::get('taxes', 'Admin\TaxController@list')->name('admin.taxes');
        Route::get('tax', 'Admin\TaxController@add')->name('admin.tax');
        Route::get('tax/{id}', 'Admin\TaxController@edit')->name('admin.tax.edit');
        Route::post('tax-post-data', 'Admin\TaxController@postData')->name('admin.tax.post');
        Route::get('tax-delete/{id}', 'Admin\TaxController@delete')->name('admin.tax.delete');

        Route::get('coupons', 'Admin\CouponController@list')->name('admin.coupons');
        Route::get('coupon', 'Admin\CouponController@add')->name('admin.coupon');
        Route::get('coupon/{id}', 'Admin\CouponController@edit')->name('admin.coupon.edit');
        Route::post('coupon-post-data', 'Admin\CouponController@postData')->name('admin.coupon.post');
        Route::get('coupon-delete/{id}', 'Admin\CouponController@delete')->name('admin.coupon.delete');

        Route::get('banners', 'Admin\BannerController@list')->name('admin.banners');
        Route::get('banner', 'Admin\BannerController@add')->name('admin.banner');
        Route::get('banner/{id}', 'Admin\BannerController@edit')->name('admin.banner.edit');
        Route::post('banner-post-data', 'Admin\BannerController@postData')->name('admin.banner.post');
        Route::get('banner-delete/{id}', 'Admin\BannerController@delete')->name('admin.banner.delete');
        
        Route::get('blog-categories', 'Admin\BlogCategoryController@list')->name('admin.blog.categories');
        Route::get('blog-category', 'Admin\BlogCategoryController@add')->name('admin.blog.category');
        Route::get('blog-category/{id}', 'Admin\BlogCategoryController@edit')->name('admin.blog.category.edit');
        Route::post('blog-category-post-data', 'Admin\BlogCategoryController@postData')->name('admin.blog.category.post');
        Route::get('blog-category-delete-data/{id}', 'Admin\BlogCategoryController@delete')->name('admin.blog.category.delete');
        
        Route::get('users', 'Admin\UserController@list')->name('admin.users');
        // Route::get('user', 'Admin\UserController@add')->name('admin.user');
        // Route::get('user/{id}', 'Admin\UserController@edit')->name('admin.user.edit');
        // Route::post('user-post-data', 'Admin\UserController@postData')->name('admin.user.post');
        Route::get('users-export', 'Admin\UserController@export')->name('admin.users.export');
        
        Route::get('blogs', 'Admin\BlogController@list')->name('admin.blogs');
        Route::get('blog', 'Admin\BlogController@add')->name('admin.blog');
        Route::get('blog/{id}', 'Admin\BlogController@edit')->name('admin.blog.edit');
        Route::post('blog-post-data', 'Admin\BlogController@postData')->name('admin.blog.post');
        Route::get('blog-delete/{id}', 'Admin\BlogController@delete')->name('admin.blog.delete');
        
        Route::get('pages', 'Admin\PageController@list')->name('admin.pages');
        Route::get('page', 'Admin\PageController@add')->name('admin.page');
        Route::get('page/{id}', 'Admin\PageController@edit')->name('admin.page.edit');
        Route::post('page-post-data', 'Admin\PageController@postData')->name('admin.page.post');
        Route::get('page-delete/{id}', 'Admin\PageController@delete')->name('admin.page.delete');

        Route::get('videos', 'Admin\VideoController@list')->name('admin.videos');
        Route::get('video', 'Admin\VideoController@add')->name('admin.video');
        Route::get('video/{id}', 'Admin\VideoController@edit')->name('admin.video.edit');
        Route::post('video-post-data', 'Admin\VideoController@postData')->name('admin.video.post');
        Route::get('video-delete/{id}', 'Admin\VideoController@delete')->name('admin.video.delete');
        
        Route::get('contacts', 'Admin\ContactController@list')->name('admin.contacts');
        Route::get('payments', 'Admin\PaymentController@list')->name('admin.payments');
        
        Route::match(['get','post'], 'inventory', 'Admin\InventoryController@inventory')->name('admin.inventory');
        Route::match(['get','post'], 'inventory-add', 'Admin\InventoryController@inventoryAdd')->name('admin.inventory.add');
        Route::match(['get','post'], 'inventory-add-stock', 'Admin\InventoryController@inventoryAddStock')->name('admin.inventory.add.stock');

        Route::get('subscriptions', 'Admin\SubscriptionController@list')->name('admin.subscriptions');

        Route::get('orders', 'Admin\OrderController@list')->name('admin.orders');
        Route::get('order/{id}', 'Admin\OrderController@view')->name('admin.order.view');
        Route::get('order-invoice/{id}', 'Admin\OrderController@viewInvoice')->name('admin.order.invoice');

        Route::get('filter-orders', 'Admin\OrderController@filter')->name('admin.order.filter');

        Route::get('enquiries', 'Admin\EnquiryController@list')->name('admin.enquiries');
        Route::get('enquiry/{id}', 'Admin\EnquiryController@view')->name('admin.enquiry.view');

        Route::get('filter-enquiries', 'Admin\EnquiryController@filter')->name('admin.enquiry.filter');

        Route::get('brands', 'Admin\BrandController@list')->name('admin.brands');
        Route::get('brand', 'Admin\BrandController@add')->name('admin.brand');
        Route::get('brand/{id}', 'Admin\BrandController@edit')->name('admin.brand.edit');
        Route::post('brand-post-data', 'Admin\BrandController@postData')->name('admin.brand.post');
        Route::get('brand-delete/{id}', 'Admin\BrandController@delete')->name('admin.brand.delete');

        Route::get('ratings', 'Admin\RatingController@list')->name('admin.ratings');
        Route::get('rating/{id}', 'Admin\RatingController@edit')->name('admin.rating.edit');
        Route::post('rating-post-data', 'Admin\RatingController@postData')->name('admin.rating.post');
        //Route::get('rating-delete/{id}', 'Admin\RatingController@delete')->name('admin.rating.delete');


        Route::get('services', 'Admin\ProductServiceController@list')->name('admin.product.services');
        Route::get('service', 'Admin\ProductServiceController@add')->name('admin.product.service');
        Route::get('service/{id}', 'Admin\ProductServiceController@edit')->name('admin.product.service.edit');
        Route::post('service-post-data', 'Admin\ProductServiceController@postData')->name('admin.product.service.post');
        Route::get('service-delete/{id}', 'Admin\ProductServiceController@delete')->name('admin.product.service.delete');


        // only crud is made, no integration yet
        Route::get('addons', 'Admin\ProductAddonController@list')->name('admin.product.addons');
        Route::get('addon', 'Admin\ProductAddonController@add')->name('admin.product.addon');
        Route::get('addon/{id}', 'Admin\ProductAddonController@edit')->name('admin.product.addon.edit');
        Route::post('addon-post-data', 'Admin\ProductAddonController@postData')->name('admin.product.addon.post');
        Route::get('addon-delete/{id}', 'Admin\ProductAddonController@delete')->name('admin.product.addon.delete');
        // only crud is made, no integration yet


        Route::get('sales', 'Admin\SalesController@sales')->name('admin.sales');
        // Route::get('addon', 'Admin\ProductAddonController@add')->name('admin.product.addon');
        // Route::get('addon/{id}', 'Admin\ProductAddonController@edit')->name('admin.product.addon.edit');
        // Route::post('addon-post-data', 'Admin\ProductAddonController@postData')->name('admin.product.addon.post');
        // Route::get('addon-delete/{id}', 'Admin\ProductAddonController@delete')->name('admin.product.addon.delete');


        
        
        Route::match(['get','post'], 'settings', 'Admin\SettingController@settings')->name('admin.settings');

        Route::group( [ 'prefix' => 'settings' ], function(){
            Route::get('seo-list', 'Admin\Setting\SeoController@list')->name('admin.settings.seo.list');
            Route::get('seo', 'Admin\Setting\SeoController@add')->name('admin.settings.seo');
            Route::get('seo/{id}', 'Admin\Setting\SeoController@edit')->name('admin.settings.seo.edit');
            Route::post('seo-post-data', 'Admin\Setting\SeoController@postData')->name('admin.settings.seo.post');
            Route::get('seo-delete/{id}', 'Admin\Setting\SeoController@delete')->name('admin.settings.seo.delete');

            Route::match(['get','post'], 'social', 'Admin\Setting\SocialController@social')->name('admin.settings.social');
            Route::match(['get','post'], 'marketing-facebook', 'Admin\Setting\MarketingController@facebook')->name('admin.settings.marketing.facebook');
            Route::match(['get','post'], 'payments', 'Admin\Setting\PaymentController@payments')->name('admin.settings.payments');


            
            
        });
        
        
        Route::get('settings/country', 'Admin\SettingController@country')->name('admin.settings.country');


        // Route::get('page', 'Admin\PageController@add')->name('admin.page');
        // Route::get('page/{id}', 'Admin\PageController@edit')->name('admin.page.edit');
        // Route::post('page-post-data', 'Admin\PageController@postData')->name('admin.page.post');

        
        

        Route::post('update-status', 'Admin\OrderController@updateStatus')->name('admin.update.status');
        Route::post('update-enquiry-status', 'Admin\EnquiryController@updateStatus')->name('admin.update.enquiry.status');


        


        Route::post('ckeditor-upload', 'Admin\CkeditorController@upload')->name('ckeditor.upload');




        Route::get('sales-data', 'Admin\ChartController@sales')->name('admin.data.sales');
        Route::get('sales-amount-data', 'Admin\ChartController@salesAmount')->name('admin.data.sales.amount');
        Route::get('highest-sale-product-data', 'Admin\ChartController@highestSaleProduct')->name('admin.highest.sale.product');
        Route::get('highest-sale-amount-product-data', 'Admin\ChartController@highestSaleAmountProduct')->name('admin.highest.income.product');

        

    });



});