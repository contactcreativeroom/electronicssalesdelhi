<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Payment;
use App\Models\Order;

use Carbon\Carbon;
use Helper;
use Auth;
use Hash;
use Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Image;
use Validator;
use Mail;
use View;

use App\Mail\SendForgotPasswordRecoveryLinkToAdminUser;

class PaymentController extends Controller
{   
    private $pagerecords;
    private $prefix = 'admin';
    private $folder = 'payment';

    public function  __construct(){
        $this->middleware('auth:admin');
        $this->pagerecords = config('constants.ADMIN_PAGE_RECORDS');
    }

    
    public function list(Request $request){ 
        $page = $request->page;
        $rows = Payment::select('payments.*','users.first_name','users.last_name','users.email','users.phone', 'orders.order_no')
        ->leftjoin('users','users.id','=','payments.user_id')
        ->join('orders','orders.id','=','payments.order_id')
        ->latest('payments.id')->paginate($this->pagerecords, ['*'], 'page', $page);
        //print '<pre>'; print_r($rows); die;
        foreach($rows as $key => $row){
            if($row->user_id == null){
                $order = Order::find($row->order_id);
                $rows[$key]->first_name = $order->first_name; 
                $rows[$key]->last_name = $order->last_name; 
                $rows[$key]->email = $order->email; 
                $rows[$key]->phone = $order->phone; 
            }
        }
        $data=array('rows'=>$rows);
        return view($this->prefix.'.'.$this->folder.'.list')->with($data);
    }

    public function view($id){
        $row = Order::select('orders.*','users.first_name','users.last_name','users.email','users.phone')->leftjoin('users','users.id','=','orders.user_id')->with([
            'products', 'billing','shipping','history','payment' => function($query){
            $query->where('status',1);
        }])->find($id);
        if($row == null){
            return to_route('admin.payments');
        } 
        if($row->user_id == null){
            $order = Order::find($row->id);
            $row->first_name = $order->first_name; 
            $row->last_name = $order->last_name; 
            $row->email = $order->email; 
            $row->phone = $order->phone; 
        }
        $data=array('row' => $row);
        return view($this->prefix.'.'.$this->folder.'.view')->with($data);
    }


    
    public function updateStatus(Request $request){ 
        $status = $request->status;
        $note = $request->note;
        $id = $request->id;
        //print $status; die;

        $order = Order::find($id);

        if(!$order){
            return array('result'=>false, 'message' => 'Something went wrong');
        }

        // 'productsHtml' => (String)View::make('front.cart.products-section')->with(compact('cart'))

        $history = $order->history()->create(['status' => $status, 'type' => strtolower($status), 'note' => $note]);
        $order->order_status = $status;
        $order->save();

        if($history){
            return array('result'=>true, 'message' => 'Order history updated!', 'historyHtml' => (String)View::make('admin.order.view-history')->with(['row' => $order]));
        }else{
            return array('result'=>false, 'message' => 'Something went wrong');
        }

        return array('count'=>$count,'result'=>false, 'message' => 'Something went wrong');
    }
    


    // public function add(){        
    //     $categories = Helper::getCategories();
    //     $taxes = Tax::get();
    //     $brands = Brand::get();
    //     $colors = Color::get();
    //     $attributes = Attribute::get();
    //     $data=array('categories'=>$categories, 'taxes'=>$taxes, 'brands'=>$brands, 'colors'=>$colors, 'attributes' => $attributes);
    //     return view($this->prefix.'.'.$this->folder.'.form')->with($data);
    // }

    // public function edit($id){
    //     $categories = Helper::getCategories();  
    //     $taxes = Tax::get();
    //     $brands = Brand::get();
    //     $colors = Color::get();
    //     $attributes=Attribute::get();
        
    //     //print '<pre>'; print_r($attributes[0]['values']); die;
    //     //$product = Product::join('categories', 'products.category_id', '=', 'categories.id')->select('products.*', 'categories.name as category_name')->find($id);
    //     $row = Product::with(
    //         //['attributes', 'attributes.details','categories]
    //         ['attributes.details' => function($query){
                
    //             $query->select('product_attribute_details.*', 'attributes.name as attribute_name', 'attribute_options.name as attribute_value')
    //             ->join('attributes','attributes.id','=', 'product_attribute_details.attribute_id')
    //             ->join('attribute_options','attribute_options.id','=', 'product_attribute_details.attribute_option_id');

    //         },
    //         'categories']
    //     )->find($id);
    //     if($row == null){
    //         return to_route('admin.products');
    //     } 

    //     //print '<pre>'; print_r($row); die;
    //     $selectedCategories = $row->categories;
    //     //print '<pre>'; print_r($selectedCategories); die;

    //     $categoriesProduct = [];
    //     foreach($selectedCategories as $selectedCategory){
    //         $categoriesProduct[] = $selectedCategory->category_id;
    //     }
    //     //print '<pre>'; print_r($categoriesProduct); die;

    //     $variants = [];
    //     foreach($row->attributes as $attribute){
    //         foreach($attribute->details as $detail){
    //             $variants[] = $detail->attribute_id;
    //         }
    //     }
        
    //     $variants = array_unique($variants);
    //     //print_r($variants); die;
        
    //     $data=array('categories'=>$categories, 'taxes'=>$taxes, 'brands'=>$brands, 'colors'=>$colors, 'attributes' => $attributes, 'row' => $row, 'categoriesProduct' => $categoriesProduct, 'variants' => $variants);
    //     return view($this->prefix.'.'.$this->folder.'.form')->with($data);
    // }

    
}
