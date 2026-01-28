<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Order;
use App\Models\Country;
use App\Models\Enquiry;

use Carbon\Carbon;
use Helper;
use Auth;
use Hash;
use Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\View;
use Image;
use Validator;
use Mail;
use Session;

use Srmklive\PayPal\Services\PayPal as PayPalClient;


class CheckoutController extends Controller
{   
    private $prefix = 'front';
    private $folder = 'checkout';

    public function  __construct(){
        //$this->middleware('auth:admin');
    }

    public function checkout(Request $request)
    {   
        $user = Auth::user();
        $cart = Helper::getCartShowList($user);
        //print '<pre>'; print_r($cart->toArray()); die;
        if($cart->count() <= 0){
            return to_route('cart');
        }
        $checkout = Helper::checkout($user);
        //print '<pre>'; print_r($checkout); die;

        $allowedPaymentMethods = Helper::getPaymentSettings();
        //print '<pre>'; print_r($allowedPaymentMethods); die;

        $isEnquiryWebsite = Helper::getWebsiteConfig('is_enquiry_website');
        $isEnquiryWebsite = $isEnquiryWebsite['is_enquiry_website'];

        $countries = Country::get(); 
        if($request->isMethod('post')){
            //print 'aa'; die;

            if(!$isEnquiryWebsite){
            
                $billing = $request->input('billing');
                $shippingAddress = $request->input('shipping_address');
                $shipping = $request->input('shipping');
                $paymentMethod = $request->input('payment_method');
                $orderType = $request->input('order_type');
                $orderNotes = $request->input('order_notes');
                $customerGST = $request->input('customer_gst');
                $localPickup = $request->input('local_pickup');

                //print '<pre>'; print_r($billing); die;
                //print '<pre>'; print_r($billing); die;
                //print '<pre>'; print_r($paymentMethod); die;
                

                //print $id; die;

                //if(empty($id)){
                $validationArray=array(
                    //'billing'=>'required|array',
                    //'billing.*'=>'required|min:1',
                    //'shipping'=>'required|array',
                    //'shipping.*'=>'required|min:1',
                    'order_type'=>'required|in:Distributor,Commercial,Personal',
                    'payment_method'=>'required|in:instamojo,cash,paypal,stripe_card',
                    'customer_gst'=>'',
                    'local_pickup'=>'',
                );
                
                if($user){
                    
                }else{
                    $validationArray['billing'] = 'required|array';
                    $validationArray['billing.first_name'] = 'required';
                    $validationArray['billing.last_name'] = 'required';
                    $validationArray['billing.company_name'] = '';
                    $validationArray['billing.country'] = '';
                    $validationArray['billing.apartment'] = 'required';
                    $validationArray['billing.street'] = '';
                    $validationArray['billing.city'] = 'required';
                    $validationArray['billing.state'] = 'required';
                    $validationArray['billing.postal'] = 'required|numeric';
                    $validationArray['billing.phone'] = 'required|numeric|digits:10';
                    $validationArray['billing.email'] = 'nullable|email';
                    
                    if($shippingAddress == 'on'){
                        $validationArray['shipping'] = 'required|array';
                        $validationArray['shipping.first_name'] = 'required';
                        $validationArray['shipping.last_name'] = 'required';
                        $validationArray['shipping.company_name'] = '';
                        $validationArray['shipping.country'] = '';
                        $validationArray['shipping.apartment'] = 'required';
                        $validationArray['shipping.street'] = '';
                        $validationArray['shipping.city'] = 'required';
                        $validationArray['shipping.state'] = 'required';
                        $validationArray['shipping.postal'] = 'required|numeric';
                        $validationArray['shipping.phone'] = 'required|numeric|digits:10';
                        $validationArray['shipping.email'] = 'nullable|email';
                    }
                }
                
                $this->validate($request, $validationArray);
                
                DB::beginTransaction();

                $isPaymentMehodAllowed = Helper::isPaymentMethodEnabled($paymentMethod);
                if(!$isPaymentMehodAllowed){
                    return to_route('home');
                }
                

                $shippingAddress = $shippingAddress == 'on' ? 1 : 0;
                $localPickup = $localPickup == 'on' ? 1 : 0;
                //die;

                $currency = Helper::getCurrency();
                
                $insertOrder = array('order_unique_id'=>Helper::unique_code(30), 'order_status'=> 'Initiated','payment_method'=>$paymentMethod,'order_type'=>$orderType,'order_notes'=>$orderNotes, 'currency' => $currency['sign'], 'discount' => null, 'local_pickup' => $localPickup);

                $coupon = Helper::getCouponDetails($user);
                //print '<pre>'; print_r($coupon); die;
                if($coupon){
                    $insertOrder['coupon_id'] = $coupon->coupon_id;
                    $insertOrder['coupon_code'] = $coupon->code;
                    $insertOrder['coupon_type'] = $coupon->amount_type;
                    $insertOrder['coupon_value'] = $coupon->amount_value;
                    $insertOrder['coupon_discount'] = $coupon->calculated_discount;
                }

                if($customerGST){
                    $insertOrder['customer_gst'] = $customerGST;
                }
                
                //print '<pre>'; print_r($insertOrder); die;

                $config = Helper::getWebsiteConfig('country_code');

                if($user){
                    $order = $user->orders()->create($insertOrder);
                }else{

                    $insertOrder['first_name'] = $billing['first_name'];
                    $insertOrder['last_name'] = $billing['last_name'];
                    $insertOrder['email'] = $billing['email'];
                    $insertOrder['country_code'] = $config['country_code'];
                    $insertOrder['phone'] = $billing['phone'];
                    $order = Order::create($insertOrder);
                }

                $order->order_no = str_pad($order->id, 8, "0", STR_PAD_LEFT);
                $order->save();
                // DB::commit();
                // die;

                if($coupon){
                    $coupon->delete();
                }

                //print '<pre>'; print_r($cart); die;
                $order->history()->create(['status'=> 'Initiated', 'type'=> 'initiated']);


                if($user){

                    $address = Helper::getDefaultBillingAndShippingAddress($user);
                    //print'<pre>';print_r($address); die;
                    $addressBilling = $address['billing'];
                    

                    $order->billing()->create(['first_name' => $addressBilling['first_name'], 'last_name' => $addressBilling['last_name'], 'company_name' => $addressBilling['company_name'], 'email' => $addressBilling['email'], 'country_code' => $addressBilling['country_code'], 'phone' => $addressBilling['phone'], 'apartment' => $addressBilling['apartment'], 'street' => $addressBilling['street'], 'city' => $addressBilling['city'], 'state' => $addressBilling['state'], 'country' => $addressBilling['country'], 'postal' => $addressBilling['postal']]);

                    if(!$localPickup){
                        $addressShipping = $address['shipping'];
                        $order->shipping()->create(['first_name' => $addressShipping['first_name'], 'last_name' => $addressShipping['last_name'], 'company_name' => $addressShipping['company_name'], 'email' => $addressShipping['email'], 'country_code' => $addressShipping['country_code'], 'phone' => $addressShipping['phone'], 'apartment' => $addressShipping['apartment'], 'street' => $addressShipping['street'], 'city' => $addressShipping['city'], 'state' => $addressShipping['state'], 'country' => $addressShipping['country'], 'postal' => $addressShipping['postal']]);
                    }
                    

                    
                }else{

                    $order->billing()->create(['first_name' => $addressBilling['first_name'], 'last_name' => $addressBilling['last_name'], 'company_name' => isset($addressBilling['company_name']) ? $addressBilling['company_name'] : null, 'email' => isset($addressBilling['email']) ? $addressBilling['email'] : null, 'country_code' => $config['country_code'], 'phone' => $addressBilling['phone'], 'apartment' => isset($addressBilling['apartment']) ? $addressBilling['apartment'] : null, 'street' => isset($addressBilling['street']) ? $addressBilling['street'] : null, 'city' => isset($addressBilling['city']) ? $addressBilling['city'] : null, 'state' => isset($addressBilling['state']) ? $addressBilling['state'] : null, 'country' => isset($addressBilling['country']) ? $addressBilling['country'] : null, 'postal' => isset($addressBilling['postal']) ? $addressBilling['postal'] : null]);

                    if(!$localPickup){
                        if($shippingAddress){
                            // $order->shipping()->create(['first_name' => $shipping['first_name'], 'last_name' => $shipping['last_name'], 'company_name' => $shipping['company_name'], 'email' => $shipping['email'], 'country_code' => $config['country_code'], 'phone' => $shipping['phone'], 'apartment' => $shipping['apartment'], 'street' => $shipping['street'], 'city' => $shipping['city'], 'state' => $shipping['state'], 'country' => $shipping['country'], 'postal' => $shipping['postal']]);

                            $order->shipping()->create(['first_name' => $shipping['first_name'], 'last_name' => $shipping['last_name'], 'company_name' => isset($shipping['company_name']) ? $shipping['company_name'] : null, 'email' => isset($shipping['email']) ? $shipping['email'] : null, 'country_code' => $config['country_code'], 'phone' => $shipping['phone'], 'apartment' => isset($shipping['apartment']) ? $shipping['apartment'] : null, 'street' => isset($shipping['street']) ? $shipping['street'] : null, 'city' => isset($shipping['city']) ? $shipping['city'] : null, 'state' => isset($shipping['state']) ? $shipping['state'] : null, 'country' => isset($shipping['country']) ? $shipping['country'] : null, 'postal' => isset($shipping['postal']) ? $shipping['postal'] : null]);
                        }else{
                            // $order->shipping()->create(['first_name' => $billing['first_name'], 'last_name' => $billing['last_name'], 'company_name' => $billing['company_name'], 'email' => $billing['email'], 'country_code' => $config['country_code'], 'phone' => $billing['phone'], 'apartment' => $billing['apartment'], 'street' => $billing['street'], 'city' => $billing['city'], 'state' => $billing['state'], 'country' => $billing['country'], 'postal' => $billing['postal']]);


                            $order->shipping()->create(['first_name' => $billing['first_name'], 'last_name' => $billing['last_name'], 'company_name' => isset($billing['company_name']) ? $billing['company_name'] : null, 'email' => isset($billing['email']) ? $billing['email'] : null, 'country_code' => $config['country_code'], 'phone' => $billing['phone'], 'apartment' => isset($billing['apartment']) ? $billing['apartment'] : null, 'street' => isset($billing['street']) ? $billing['street'] : null, 'city' => isset($billing['city']) ? $billing['city'] : null, 'state' => isset($billing['state']) ? $billing['state'] : null, 'country' => isset($billing['country']) ? $billing['country'] : null, 'postal' => isset($billing['postal']) ? $billing['postal'] : null]);
                        }
                        
                        $shippingState = $order->shipping->state;
                    }
                }


                $sameShippingState = false;

                if(isset($shippingState) && (strtolower($shippingState) == strtolower(config('constants.ADDRESS.state')))){
                    $sameShippingState = true;
                }
                

                foreach($cart as $cartSingle){
                    //print '<pre>'; print_r($cartSingle); die;
                    //continue;

                    $attributes = null;
                    $attributesArray = [];
                    if($cartSingle->is_variant){
                        foreach($cartSingle->attribute->details as $key => $detail){
                            $attributesArray[$key]['attribute_name'] = $detail->attribute_name;
                            $attributesArray[$key]['attribute_option_name'] = $detail->attribute_option_name;
                        }
                        $attributes = json_encode($attributesArray);
                    }

                    // if($cartSingle->is_variant){
                    //     //print 'a'; die;
                    //     $cartSingle->attribute->quantity;
                        
                    // }else{
                    //     //print 'b'; die;
                    //     $quantityDB = $cartSingle->quantity;
                    // }
                    // print_r($quantityDB);

                    // continue;

                    
                    $orderProduct = Helper::getProductOrderPriceDetails($cartSingle, $sameShippingState);
                    
                    //print '<pre>'; print_r($orderProduct); die;
                    

                    $orderProduct = $order->products()->create([
                    
                        'product_id' => $cartSingle->product_id,
                        'product_attribute_id' => $cartSingle->product_attribute_id,


                        'name' => $cartSingle->name,
                        'short_description' => $cartSingle->short_description,
                        'description' => $cartSingle->description,
                        'sku' => $cartSingle->is_variant ? $cartSingle->attribute->sku : $cartSingle->sku,
                        'image' => $cartSingle->is_variant ? $cartSingle->attribute->image : $cartSingle->image,
                        'hover_image' => $cartSingle->is_variant ? $cartSingle->attribute->hover_image : $cartSingle->hover_image,
                        'product_type' => $cartSingle->product_type,
                        'affiliate_link' => $cartSingle->affiliate_link,
                        'licence_name' => $cartSingle->licence_name,
                        'licence_key' => $cartSingle->licence_key,
                        'file_type' => $cartSingle->file_type,
                        'link' => $cartSingle->link,
                        'file' => $cartSingle->file,

                        'quantity' => $cartSingle->quantity,
                        //'price' => $cartSingle->is_variant ? $cartSingle->attribute->price : $cartSingle->productPrice(),
                        //'old_price' => $cartSingle->is_variant ? $cartSingle->attribute->old_price : $cartSingle->productOldPrice(), 
                        'price' => $orderProduct['price'],
                        'old_price' => $orderProduct['old_price'], 

                        'sale_price' => $orderProduct['sale_price'],
                        'final_price' => $orderProduct['final_price'],

                        'tax_id' => $orderProduct['id'],
                        'tax_name' => $orderProduct['tax_name'],

                        'state_tax_name' => isset($orderProduct['state_tax_name']) ? $orderProduct['state_tax_name'] : null,
                        'state_tax' => isset($orderProduct['state_tax']) ? $orderProduct['state_tax'] : null,
                        'state_tax_amount' => isset($orderProduct['state_tax_amount']) ? $orderProduct['state_tax_amount'] : null,

                        'central_tax_name' => isset($orderProduct['central_tax_name']) ? $orderProduct['central_tax_name'] : null,
                        'central_tax' => isset($orderProduct['central_tax']) ? $orderProduct['central_tax'] : null,
                        'central_tax_amount' => isset($orderProduct['central_tax_amount']) ? $orderProduct['central_tax_amount'] : null,

                        'integrated_tax_name' => isset($orderProduct['integrated_tax_name']) ? $orderProduct['integrated_tax_name'] : null,
                        'integrated_tax' => isset($orderProduct['integrated_tax']) ? $orderProduct['integrated_tax'] : null,
                        'integrated_tax_amount' => isset($orderProduct['integrated_tax_amount']) ? $orderProduct['integrated_tax_amount'] : null,

                        'tax' => $orderProduct['tax'],
                        'tax_value' => $orderProduct['tax_value'],

                        'is_tax_included' => $cartSingle->is_tax_included,

                        'brand_id' => $cartSingle->brand_id,
                        'brand_name' => Helper::getBrandName($cartSingle->brand_id),
                        'color_id' => $cartSingle->color_id,
                        'color_name' => Helper::getColorName($cartSingle->color_id),
                        'vendor_id' => $cartSingle->vendor_id,
                        'group_id' => $cartSingle->group_id,
                        'is_featured' => $cartSingle->is_featured,
                        'is_sample' => $cartSingle->is_sample,
                        'is_sale' => $cartSingle->is_sale,
                        'is_new' => $cartSingle->is_new,
                        'is_hot' => $cartSingle->is_hot,
                        'is_best_sell' => $cartSingle->is_best_sell,
                        'is_variant' => $cartSingle->is_variant,
                        'min_quantity' => $cartSingle->is_variant ? $cartSingle->attribute->min_quantity : $cartSingle->min_quantity,
                        'length' => $cartSingle->is_variant ? $cartSingle->attribute->length : $cartSingle->length,
                        'width' => $cartSingle->is_variant ? $cartSingle->attribute->width : $cartSingle->width,
                        'height' => $cartSingle->is_variant ? $cartSingle->attribute->height : $cartSingle->height,
                        'weight' => $cartSingle->is_variant ? $cartSingle->attribute->weight : $cartSingle->weight,
                        'attributes' => $attributes,

                        ]);

                        $config = Helper::getWebsiteConfig('product_services');
                        if($config['product_services']){
                            if(count($cartSingle->services) > 0){
                                foreach($cartSingle->services as $service){
                                    $orderProduct->services()->create(['name' => $service->name, 'slug' => $service->slug, 'image' => $service->image, 'summary' => $service->summary, 'description' => $service->description, 'price' => $service->price, 'old_price' => $service->old_price]);
                                }
                            }
                        }
                }
                //die;


                if($order){
                    //$cartObj = Helper::getCartObj($user);
                    //$cartObj->delete();
                    
                    $payment = Helper::makePayment($order, $paymentMethod, $user);
                    if($payment['result'] && $paymentMethod == 'stripe_card'){
                        return to_route('stripe.checkout', ['order_id' => $order->order_unique_id]);
                    }
                    if($payment['result']){
                        DB::commit();
                        return to_route('order.placed', ['order' => $order->order_unique_id]);
                    }else{
                        return to_route('order.placed', ['order' => $order->order_unique_id]);
                    }
                    
                }else{
                    return to_route('order.placed', ['order' => $order->order_unique_id]);
                }
            
            }else{

                // enquiry code starts here

                $billing = $request->input('billing');
                $shippingAddress = $request->input('shipping_address');
                $shipping = $request->input('shipping');
                $orderType = $request->input('order_type');
                $orderNotes = $request->input('order_notes');
                $customerGST = $request->input('customer_gst');

                //print $id; die;

                
                $validationArray=array( 
                    'order_type'=>'required|in:Distributor,Commercial,Personal',
                    'customer_gst'=>'',
                );
                
                if($user){
                    
                }else{
                    $validationArray['billing'] = 'required|array';
                    $validationArray['billing.first_name'] = 'required';
                    $validationArray['billing.last_name'] = 'required';
                    $validationArray['billing.company_name'] = '';
                    $validationArray['billing.country'] = '';
                    $validationArray['billing.apartment'] = 'required';
                    $validationArray['billing.street'] = '';
                    $validationArray['billing.city'] = 'required';
                    $validationArray['billing.state'] = 'required';
                    $validationArray['billing.postal'] = 'required|numeric';
                    $validationArray['billing.phone'] = 'required|numeric|digits:10';
                    $validationArray['billing.email'] = 'nullable|email';
                    
                    if($shippingAddress == 'on'){
                        $validationArray['shipping'] = 'required|array';
                        $validationArray['shipping.first_name'] = 'required';
                        $validationArray['shipping.last_name'] = 'required';
                        $validationArray['shipping.company_name'] = '';
                        $validationArray['shipping.country'] = '';
                        $validationArray['shipping.apartment'] = 'required';
                        $validationArray['shipping.street'] = '';
                        $validationArray['shipping.city'] = 'required';
                        $validationArray['shipping.state'] = 'required';
                        $validationArray['shipping.postal'] = 'required|numeric';
                        $validationArray['shipping.phone'] = 'required|numeric|digits:10';
                        $validationArray['shipping.email'] = 'nullable|email';
                    }
                }
                
                $this->validate($request, $validationArray);
                
                DB::beginTransaction();
                

                $shippingAddress = $shippingAddress == 'on' ? 1 : 0;
                //die;

                $currency = Helper::getCurrency();
                
                $insertEnquiry = array('enquiry_unique_id'=>Helper::unique_code(30), 'enquiry_status'=> 'Initiated', 'order_type'=>$orderType,'order_notes'=>$orderNotes, 'currency' => $currency['sign'], 'discount' => null);


                if($customerGST){
                    $insertEnquiry['customer_gst'] = $customerGST;
                }
                
                //print '<pre>'; print_r($insertEnquiry); die;

                $config = Helper::getWebsiteConfig('country_code');

                if($user){
                    $enquiry = $user->enquiries()->create($insertEnquiry);
                }else{

                    $insertEnquiry['first_name'] = $billing['first_name'];
                    $insertEnquiry['last_name'] = $billing['last_name'];
                    $insertEnquiry['email'] = isset($billing['email']) ? $billing['email'] : null;
                    $insertEnquiry['country_code'] = $config['country_code'];
                    $insertEnquiry['phone'] = $billing['phone'];
                    $enquiry = Enquiry::create($insertEnquiry);
                }

                
                $enquiry->enquiry_no = str_pad($enquiry->id, 8, "0", STR_PAD_LEFT);
                $enquiry->save();
                // DB::commit();
                // die;

                //print '<pre>'; print_r($cart); die;
                $enquiry->history()->create(['status'=> 'Initiated', 'type'=> 'initiated']);

                //Start: Send data to esdmanagement code by rakesh

                $productNames = $cart->pluck('name')->toArray();
                $productsString = '';
                foreach($productNames as $index => $productName) {
                    $productsString .= ($index + 1) . '):- ' . $productName;
                    if($index < count($productNames) - 1) {
                        $productsString .= ', ';
                    }
                }


                // Prepare location from billing address
                $locationParts = [];
                if(isset($billing['apartment'])) {
                    $locationParts[] = $billing['apartment'];
                }
                if(isset($billing['city'])) {
                    $locationParts[] = $billing['city'];
                }
                if(isset($billing['state'])) {
                    $locationParts[] = $billing['state'];
                }
                if(isset($billing['postal'])) {
                    $locationParts[] = $billing['postal'];
                }
                $location = !empty($locationParts) ? implode(', ', $locationParts) : null;

                // Prepare detailed remarks
                $remarksDetails = [];
                foreach($cart as $cartSingle) {
                    $productDetail = [
                        'name' => $cartSingle->name,
                        'quantity' => $cartSingle->quantity,
                        'price' => $cartSingle->productPrice(),
                    ];
                    
                    if($cartSingle->is_variant && isset($cartSingle->attribute)) {
                        $productDetail['sku'] = $cartSingle->attribute->sku ?? $cartSingle->sku;
                        if(isset($cartSingle->attribute->details)) {
                            $attributes = [];
                            foreach($cartSingle->attribute->details as $detail) {
                                $attributes[] = $detail->attribute_name . ': ' . $detail->attribute_option_name;
                            }
                            $productDetail['attributes'] = implode(', ', $attributes);
                        }
                    } else {
                        $productDetail['sku'] = $cartSingle->sku;
                    }
                    
                    $remarksDetails[] = $productDetail;
                }
                $remarks = json_encode($remarksDetails, JSON_PRETTY_PRINT);

                // Prepare API request data
                $dataSend = [
                    'first_name' => $billing['first_name'] . ' ' . $billing['last_name'],
                    'location' => $location,
                    'phone' => $billing['phone'],
                    'product' => $productsString,
                    'remarks' => $remarks,
                ];
 
                // Make API request
                $response = Http::withHeaders([
                    'X-API-KEY' => config('constants.ESDMANAGEMENT_KEY')
                ])->post(config('constants.ESDMANAGEMENT_URL') . '/product-enquiry', $dataSend);

                //End: Send data to esdmanagement code by rakesh

                if($user){

                    $address = Helper::getDefaultBillingAndShippingAddress($user);
                    //print'<pre>';print_r($address); die;
                    $addressBilling = $address['billing'];
                    

                    // $enquiry->billing()->create(['first_name' => $addressBilling['first_name'], 'last_name' => $addressBilling['last_name'], 'company_name' => $addressBilling['company_name'], 'email' => $addressBilling['email'], 'country_code' => $addressBilling['country_code'], 'phone' => $addressBilling['phone'], 'apartment' => $addressBilling['apartment'], 'street' => $addressBilling['street'], 'city' => $addressBilling['city'], 'state' => $addressBilling['state'], 'country' => $addressBilling['country'], 'postal' => $addressBilling['postal']]);

                    $enquiry->billing()->create(['first_name' => $addressBilling['first_name'], 'last_name' => $addressBilling['last_name'], 'company_name' => isset($addressBilling['company_name']) ? $addressBilling['company_name'] : null, 'email' => isset($addressBilling['email']) ? $addressBilling['email'] : null, 'country_code' => $config['country_code'], 'phone' => $addressBilling['phone'], 'apartment' => isset($addressBilling['apartment']) ? $addressBilling['apartment'] : null, 'street' => isset($addressBilling['street']) ? $addressBilling['street'] : null, 'city' => isset($addressBilling['city']) ? $addressBilling['city'] : null, 'state' => isset($addressBilling['state']) ? $addressBilling['state'] : null, 'country' => isset($addressBilling['country']) ? $addressBilling['country'] : null, 'postal' => isset($addressBilling['postal']) ? $addressBilling['postal'] : null]);

                    
                }else{
                    $enquiry->billing()->create(['first_name' => $billing['first_name'], 'last_name' => $billing['last_name'], 'company_name' => isset($billing['company_name']) ? $billing['company_name'] : null, 'email' => isset($billing['email']) ? $billing['email'] : null, 'country_code' => $config['country_code'], 'phone' => $billing['phone'], 'apartment' => isset($billing['apartment']) ? $billing['apartment'] : null, 'street' => isset($billing['street']) ? $billing['street'] : null, 'city' => isset($billing['city']) ? $billing['city'] : null, 'state' => isset($billing['state']) ? $billing['state'] : null, 'country' => isset($billing['country']) ? $billing['country'] : null, 'postal' => isset($billing['postal']) ? $billing['postal'] : null]);
                    
                }


                $sameShippingState = false;

                if(isset($shippingState) && (strtolower($shippingState) == strtolower(config('constants.ADDRESS.state')))){
                    $sameShippingState = true;
                }
                

                foreach($cart as $cartSingle){
                    //print '<pre>'; print_r($cartSingle); die;
                    //continue;

                    $attributes = null;
                    $attributesArray = [];
                    if($cartSingle->is_variant){
                        foreach($cartSingle->attribute->details as $key => $detail){
                            $attributesArray[$key]['attribute_name'] = $detail->attribute_name;
                            $attributesArray[$key]['attribute_option_name'] = $detail->attribute_option_name;
                        }
                        $attributes = json_encode($attributesArray);
                    }

                    // if($cartSingle->is_variant){
                    //     //print 'a'; die;
                    //     $cartSingle->attribute->quantity;
                        
                    // }else{
                    //     //print 'b'; die;
                    //     $quantityDB = $cartSingle->quantity;
                    // }
                    // print_r($quantityDB);

                    // continue;

                    
                    $enquiryProduct = Helper::getProductOrderPriceDetails($cartSingle, $sameShippingState);
                    
                    //print '<pre>'; print_r($enquiryProduct); die;
                    

                    $enquiryProduct = $enquiry->products()->create([
                    
                        'product_id' => $cartSingle->product_id,
                        'product_attribute_id' => $cartSingle->product_attribute_id,


                        'name' => $cartSingle->name,
                        'short_description' => $cartSingle->short_description,
                        'description' => $cartSingle->description,
                        'sku' => $cartSingle->is_variant ? $cartSingle->attribute->sku : $cartSingle->sku,
                        'image' => $cartSingle->is_variant ? $cartSingle->attribute->image : $cartSingle->image,
                        'hover_image' => $cartSingle->is_variant ? $cartSingle->attribute->hover_image : $cartSingle->hover_image,
                        'product_type' => $cartSingle->product_type,
                        'affiliate_link' => $cartSingle->affiliate_link,
                        'licence_name' => $cartSingle->licence_name,
                        'licence_key' => $cartSingle->licence_key,
                        'file_type' => $cartSingle->file_type,
                        'link' => $cartSingle->link,
                        'file' => $cartSingle->file,

                        'quantity' => $cartSingle->quantity,
                        //'price' => $cartSingle->is_variant ? $cartSingle->attribute->price : $cartSingle->productPrice(),
                        //'old_price' => $cartSingle->is_variant ? $cartSingle->attribute->old_price : $cartSingle->productOldPrice(), 
                        'price' => $enquiryProduct['price'],
                        'old_price' => $enquiryProduct['old_price'], 

                        'sale_price' => $enquiryProduct['sale_price'],
                        'final_price' => $enquiryProduct['final_price'],

                        'tax_id' => $enquiryProduct['id'],
                        'tax_name' => $enquiryProduct['tax_name'],

                        'state_tax_name' => isset($enquiryProduct['state_tax_name']) ? $enquiryProduct['state_tax_name'] : null,
                        'state_tax' => isset($enquiryProduct['state_tax']) ? $enquiryProduct['state_tax'] : null,
                        'state_tax_amount' => isset($enquiryProduct['state_tax_amount']) ? $enquiryProduct['state_tax_amount'] : null,

                        'central_tax_name' => isset($enquiryProduct['central_tax_name']) ? $enquiryProduct['central_tax_name'] : null,
                        'central_tax' => isset($enquiryProduct['central_tax']) ? $enquiryProduct['central_tax'] : null,
                        'central_tax_amount' => isset($enquiryProduct['central_tax_amount']) ? $enquiryProduct['central_tax_amount'] : null,

                        'integrated_tax_name' => isset($enquiryProduct['integrated_tax_name']) ? $enquiryProduct['integrated_tax_name'] : null,
                        'integrated_tax' => isset($enquiryProduct['integrated_tax']) ? $enquiryProduct['integrated_tax'] : null,
                        'integrated_tax_amount' => isset($enquiryProduct['integrated_tax_amount']) ? $enquiryProduct['integrated_tax_amount'] : null,

                        'tax' => $enquiryProduct['tax'],
                        'tax_value' => $enquiryProduct['tax_value'],

                        'is_tax_included' => $cartSingle->is_tax_included,

                        'brand_id' => $cartSingle->brand_id,
                        'brand_name' => Helper::getBrandName($cartSingle->brand_id),
                        'color_id' => $cartSingle->color_id,
                        'color_name' => Helper::getColorName($cartSingle->color_id),
                        'vendor_id' => $cartSingle->vendor_id,
                        'group_id' => $cartSingle->group_id,
                        'is_featured' => $cartSingle->is_featured,
                        'is_sample' => $cartSingle->is_sample,
                        'is_sale' => $cartSingle->is_sale,
                        'is_new' => $cartSingle->is_new,
                        'is_hot' => $cartSingle->is_hot,
                        'is_best_sell' => $cartSingle->is_best_sell,
                        'is_variant' => $cartSingle->is_variant,
                        'min_quantity' => $cartSingle->is_variant ? $cartSingle->attribute->min_quantity : $cartSingle->min_quantity,
                        'length' => $cartSingle->is_variant ? $cartSingle->attribute->length : $cartSingle->length,
                        'width' => $cartSingle->is_variant ? $cartSingle->attribute->width : $cartSingle->width,
                        'height' => $cartSingle->is_variant ? $cartSingle->attribute->height : $cartSingle->height,
                        'weight' => $cartSingle->is_variant ? $cartSingle->attribute->weight : $cartSingle->weight,
                        'attributes' => $attributes,

                        ]);

                        $config = Helper::getWebsiteConfig('product_services');
                        if($config['product_services']){
                            if(count($cartSingle->services) > 0){
                                foreach($cartSingle->services as $service){
                                    $enquiryProduct->services()->create(['name' => $service->name, 'slug' => $service->slug, 'image' => $service->image, 'summary' => $service->summary, 'description' => $service->description, 'price' => $service->price, 'old_price' => $service->old_price]);
                                }
                            }
                        }
                }
                //die;

                $logo = Helper::getLightLogo();

                if($user){
                    
                    if($user->email){
                        $emailData = array('logo' => $logo, 'name' => $user->first_name.' '.$user->last_name, 'email' => $user->email, 'country_code' => $user->country_code, 'phone' => $user->phone, 'enquiry_no' => $enquiry->enquiry_no, 'enquiry' => $enquiry, 'to' => $user->email);

                        dispatch(new \App\Jobs\EnquiryPlacedQueue($emailData));
                    }
    
                    $emailDataAdmin = array('logo' => $logo, 'name' => $user->first_name.' '.$user->last_name, 'email' => $user->email, 'country_code' => $user->country_code, 'phone' => $user->phone, 'enquiry_no' => $enquiry->enquiry_no, 'enquiry' => $enquiry, 'to' => config('constants.EMAIL.send'));
    
                }else{
    
                    $config = Helper::getWebsiteConfig('country_code');
                    
                    if($enquiry->email){
                        $emailData = array('logo' => $logo, 'name' => $enquiry->first_name.' '.$enquiry->last_name, 'email' => $enquiry->email, 'country_code' => $config['country_code'], 'phone' => $enquiry->phone, 'enquiry_no' => $enquiry->enquiry_no, 'enquiry' => $enquiry->toArray(), 'to' => $enquiry->email);
                        
                        dispatch(new \App\Jobs\EnquiryPlacedQueue($emailData));
                        
                    }
    
                    $emailDataAdmin = array('logo' => $logo, 'name' => $enquiry->first_name.' '.$enquiry->last_name, 'email' => $enquiry->email, 'country_code' => $config['country_code'], 'phone' => $enquiry->phone, 'enquiry_no' => $enquiry->enquiry_no, 'enquiry' => $enquiry, 'to' => config('constants.EMAIL.send'));
                    
                    
                }
                
                

                dispatch(new \App\Jobs\EnquiryAdminPlacedQueue($emailDataAdmin));


                if($enquiry){
                    //$cartObj = Helper::getCartObj($user);
                    //$cartObj->delete();
                    DB::commit();
                    return to_route('enquiry.placed', ['enquiry' => $enquiry->enquiry_unique_id]);
                }else{
                    return to_route('enquiry.placed', ['enquiry' => $enquiry->enquiry_unique_id]);
                }

            }
        }



        if($user){
            $addressesObj = $user->addresses();
            $addressesCount = $addressesObj->count();
        }else{
            $addressesCount = 0;
        }
        
        
        $addressBilling = (object)[];
        $addressShipping = (object)[];
        if($addressesCount > 0){
            $address = Helper::getDefaultBillingAndShippingAddress($user);
            $addressBilling = $address['billing'];
            $addressShipping = $address['shipping'];
        }        

        if($user){
            $addresses = $addressesObj->get();
        }else{
            $addresses = [];
        }

        //print_r($addresses); die;

        return view($this->prefix.'.'.$this->folder.'.checkout')->with(compact('cart','checkout','addresses','addressBilling','addressShipping','allowedPaymentMethods','countries', 'isEnquiryWebsite'));
        
    }


    
    public function instamojoRedirect(Request $request)
    { 

        $uniqueID = Session::get('instamojo');
        //print '<pre>'; print_R($data);

        //print_r($_GET); die;

        DB::beginTransaction();

        $order = Order::where('order_unique_id',$uniqueID)->first();
        //print '<pre>'; print_r($order); die;
        $payment = $order->payments()->where('order_id',$order->id)->where('type','instamojo')->where('payment_id',null)->latest()->first();
        //print '<pre>'; print_r($payment); die;

        $user = Auth::user();

        if($_GET['payment_status'] == 'Credit'){
            $payment->payment_id = $_GET['payment_id'];
            $payment->payment_response = json_encode($_GET);
            $payment->payment_status = 'Paid';
            $payment->status = 1;
            $payment->save();
    
            $order->order_status = 'Payment Done';
            $order->is_payment_done = 1;
            $order->status = 1;
            $order->save();


            // $order, $user, $productID, $productAttributeID, $quantity, $productPrice, $event, $type, $remarks, $userLevel, $note
            Helper::addStockLog($order, $user, null, null, null, null, 'sold', 2, 'Product sold', 1, null);

            
            if($user){
                $emailData = array('name' => $user->first_name.' '.$user->last_name, 'email' => $user->email, 'country_code' => $user->country_code, 'phone' => $user->phone, 'order_no' => $order->order_no, 'order' => $order, 'to' => $user->email);
                
                $emailDataAdmin = array('name' => $user->first_name.' '.$user->last_name, 'email' => $user->email, 'country_code' => $user->country_code, 'phone' => $user->phone, 'order_no' => $order->order_no, 'order' => $order, 'to' => config('constants.EMAIL.send'));
            }else{
                $config = Helper::getWebsiteConfig('country_code');

                $emailData = array('name' => $order->first_name.' '.$order->last_name, 'email' => $order->email, 'country_code' => $config['country_code'], 'phone' => $order->phone, 'order_no' => $order->order_no, 'order' => $order, 'to' => $order->email);
                
                $emailDataAdmin = array('name' => $order->first_name.' '.$order->last_name, 'email' => $order->email, 'country_code' => $config['country_code'], 'phone' => $order->phone, 'order_no' => $order->order_no, 'order' => $order, 'to' => config('constants.EMAIL.send'));
            }

            dispatch(new \App\Jobs\OrderPlacedQueue($emailData));

            dispatch(new \App\Jobs\OrderAdminPlacedQueue($emailDataAdmin));
            
            $order->history()->create(['status'=> 'Payment Done', 'type'=> 'payment_done']);
        }else{

            // $_GET['payment_status'] = Failed     // case

            $payment->payment_id = $_GET['payment_id'];
            $payment->payment_response = json_encode($_GET);
            $payment->payment_status = 'Cancelled';
            //$payment->status = 0;
            $payment->save();

            $order->order_status = 'Payment Cancel';
            $order->is_payment_done = 0;
            $order->save();
            
            $order->history()->create(['status'=> 'Payment Cancel', 'type'=> 'payment_cancel']);
        }

        Session::forget('instamojo');
        DB::commit();

        if($payment && $_GET['payment_status'] == 'Credit'){
            return to_route('order.placed', ['order' => $order->order_unique_id]);
        }else{
            return to_route('order.placed', ['order' => $order->order_unique_id]);
        }
    }


    public function paypalRedirect(Request $request){

        
        //print $request->order_id; die;
 
        $user = Auth::user();

        $order = Order::where('order_unique_id',$request->order_id)->first();
        //print '<pre>'; print_r($order); die;
        $payment = $order->payments()->where('order_id',$order->id)->where('type','paypal')->where('payment_id',null)->latest()->first();
        //print '<pre>'; print_r($payment); die;


        //print '<pre>';print_r($order); die;

        if($request->payment_status == 'success'){
        
            //$order = $provider->capturePaymentOrder($order_id);

            //die;

            $provider = new PayPalClient;
            //print '<pre>'; print_r($provider); die;
            $provider->setApiCredentials(config('paypal'));
            $paypalToken = $provider->getAccessToken();
            $response = $provider->capturePaymentOrder($request->token);

            //print '<pre>'; print_r($response); die;
            
            if((isset($response['status']) && $response['status'] != 'COMPLETED') || (isset($response['error']) && count($response['error']) > 0)){
                return to_route('order.placed', ['order' => $order->order_unique_id]);
                //print 'Payment Failure'; die;

                //return redirect()->to('order-failure/'.$order->order_unique_id);
            }


            $payment->payment_id = $request->payment_id;
            $payment->payment_response = json_encode($_GET); // review it
            $payment->payment_status = 'Paid';
            $payment->status = 1;
            $payment->save();
    
            $order->order_status = 'Payment Done';
            $order->is_payment_done = 1;
            $order->status = 1;
            $order->save();


            // $order, $user, $productID, $productAttributeID, $quantity, $productPrice, $event, $type, $remarks, $userLevel, $note
            Helper::addStockLog($order, $user, null, null, null, null, 'sold', 2, 'Product sold', 1, null);

            $logo = Helper::getLightLogo();
            
            if($user){
                $emailData = array('logo' => $logo, 'name' => $user->first_name.' '.$user->last_name, 'email' => $user->email, 'country_code' => $user->country_code, 'phone' => $user->phone, 'order_no' => $order->order_no, 'order' => $order, 'to' => $user->email);
                
                $emailDataAdmin = array('logo' => $logo, 'name' => $user->first_name.' '.$user->last_name, 'email' => $user->email, 'country_code' => $user->country_code, 'phone' => $user->phone, 'order_no' => $order->order_no, 'order' => $order, 'to' => config('constants.EMAIL.send'));
            }else{
                $config = Helper::getWebsiteConfig('country_code');

                $emailData = array('logo' => $logo, 'name' => $order->first_name.' '.$order->last_name, 'email' => $order->email, 'country_code' => $config['country_code'], 'phone' => $order->phone, 'order_no' => $order->order_no, 'order' => $order, 'to' => $order->email);
                
                $emailDataAdmin = array('logo' => $logo, 'name' => $order->first_name.' '.$order->last_name, 'email' => $order->email, 'country_code' => $config['country_code'], 'phone' => $order->phone, 'order_no' => $order->order_no, 'order' => $order, 'to' => config('constants.EMAIL.send'));
            }

            dispatch(new \App\Jobs\OrderPlacedQueue($emailData));

            dispatch(new \App\Jobs\OrderAdminPlacedQueue($emailDataAdmin));
            
            $order->history()->create(['status'=> 'Payment Done', 'type'=> 'payment_done']);

            //return redirect()->to('order-success/'.$order->order_unique_id);

        }else if($request->payment_status == 'failure'){
            return to_route('order.placed', ['order' => $order->order_unique_id]);

            //print 'Payment failed'; die;
            //return redirect()->to('order-failure/'.$order->order_unique_id);
        }

        DB::commit();

        if($payment && $request->payment_status == 'success' && isset($response) && $response['status'] == 'COMPLETED'){
            return to_route('order.placed', ['order' => $order->order_unique_id]);
        }else{
            return to_route('order.placed', ['order' => $order->order_unique_id]);
        }
    }


    public function checkoutStripeCard(Request $request){
 
        $user = Auth::user();

        $order = Order::where('order_unique_id',$request->order_id)->first();
        //print '<pre>'; print_r($order); die;
        $payment = $order->payments()->where('order_id',$order->id)->where('type','stripe_card')->where('payment_id',null)->latest()->first();
        //print '<pre>'; print_r($payment); die;

        if ($request->isMethod('post')){

            $paymentMethod = $request->input('payment_method');
            //print $paymentMethod; die;

            try {

                if($user){
                    $user->createOrGetStripeCustomer();
                    $user->updateDefaultPaymentMethod($paymentMethod);
                    $stripeCharge = $user->charge(
                        100 * $payment->amount, $paymentMethod
                    );

                }else{
                    $order->createOrGetStripeCustomer();
                    $order->updateDefaultPaymentMethod($paymentMethod);
                    $stripeCharge = $order->charge(
                        100 * $payment->amount, $paymentMethod
                    );
                }

                } catch (\Exception $exception) {
                    //print $exception->getMessage(); die;
                    Helper::flashMessage(false, $exception->getMessage());
                    return to_route('order.placed', ['order' => $order->order_unique_id]);
                    //return back()->with('error', $exception->getMessage());
                }

                //print '<pre>'; print_r($stripeCharge); die;
                
                // $options = [

                //         //'off_session' => true,
                //     // 'automatic_payment_methods' => [
                //     //     'enabled' => false,
                //     //   ],
                // ];

                // if($user){
                //     $user->createOrGetStripeCustomer();
                //     $user->updateDefaultPaymentMethod($paymentMethod);
                //     $user->charge(100 * $payment->amount, $paymentMethod, $options);
                // }else{
                //     $order->createOrGetStripeCustomer();
                //     $order->updateDefaultPaymentMethod($paymentMethod);
                //     $order->charge(100 * $payment->amount, $paymentMethod, $options);
                // }
            // } catch (\Exception $exception) {
            //     print 'a'; print $exception->getMessage(); die;
            //     //return back()->with('error', $exception->getMessage());
            // }


            $payment->payment_id = $stripeCharge->id;
            $payment->payment_response = json_encode($stripeCharge);
            $payment->payment_status = 'Paid';
            $payment->status = 1;
            $payment->save();
    
            $order->order_status = 'Payment Done';
            $order->is_payment_done = 1;
            $order->status = 1;
            $order->save();


            // $order, $user, $productID, $productAttributeID, $quantity, $productPrice, $event, $type, $remarks, $userLevel, $note
            Helper::addStockLog($order, $user, null, null, null, null, 'sold', 2, 'Product sold', 1, null);

            $logo = Helper::getLightLogo();
            
            if($user){
                $emailData = array('logo' => $logo, 'name' => $user->first_name.' '.$user->last_name, 'email' => $user->email, 'country_code' => $user->country_code, 'phone' => $user->phone, 'order_no' => $order->order_no, 'order' => $order, 'to' => $user->email);
                
                $emailDataAdmin = array('logo' => $logo, 'name' => $user->first_name.' '.$user->last_name, 'email' => $user->email, 'country_code' => $user->country_code, 'phone' => $user->phone, 'order_no' => $order->order_no, 'order' => $order, 'to' => config('constants.EMAIL.send'));
            }else{
                $config = Helper::getWebsiteConfig('country_code');

                $emailData = array('logo' => $logo, 'name' => $order->first_name.' '.$order->last_name, 'email' => $order->email, 'country_code' => $config['country_code'], 'phone' => $order->phone, 'order_no' => $order->order_no, 'order' => $order, 'to' => $order->email);
                
                $emailDataAdmin = array('logo' => $logo, 'name' => $order->first_name.' '.$order->last_name, 'email' => $order->email, 'country_code' => $config['country_code'], 'phone' => $order->phone, 'order_no' => $order->order_no, 'order' => $order, 'to' => config('constants.EMAIL.send'));
            }

            dispatch(new \App\Jobs\OrderPlacedQueue($emailData));

            dispatch(new \App\Jobs\OrderAdminPlacedQueue($emailDataAdmin));
            
            $order->history()->create(['status'=> 'Payment Done', 'type'=> 'payment_done']);

            return to_route('order.placed', ['order' => $order->order_unique_id]);
            
            //return to_route('order.placed', ['order' => $order->order_unique_id]);
            

        }else{
            if($user){
                //$intent = auth()->user()->createSetupIntent();
                $intent = $user->createSetupIntent();
            }else{
                //$orderObj = new Order();
                $intent = $order->createSetupIntent();
            }

            //print '<pre>'; print_r($intent); die;


            return view($this->prefix.'.'.$this->folder.'.stripe-payment')->with(compact('order','payment','intent'));
        }

        

        


        


        // DB::commit();

        // if($payment && $request->payment_status == 'success' && isset($response) && $response['status'] == 'COMPLETED'){
        //     return to_route('order.placed', ['order' => $order->order_unique_id]);
        // }else{
        //     return to_route('order.placed', ['order' => $order->order_unique_id]);
        // }
    }



        
    

}
