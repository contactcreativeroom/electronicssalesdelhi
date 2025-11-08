<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Rating;
use App\Models\Product;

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

use App\Mail\SendForgotPasswordRecoveryLinkToAdminUser;

class RatingController extends Controller
{   
    private $pagerecords;
    private $prefix = 'admin';
    private $folder = 'rating';

    public function  __construct(){
        $this->middleware('auth:admin');
        $this->pagerecords = config('constants.ADMIN_PAGE_RECORDS');
    }

    
    public function list(Request $request){ 
        $page = $request->page;
        $rows = Rating::latest()->paginate($this->pagerecords, ['*'], 'page', $page);
        //print '<pre>'; print_r($rows); die;
        $data=array('rows'=>$rows);
        return view($this->prefix.'.'.$this->folder.'.list')->with($data);
    }

    public function edit($id){
        //print '<pre>'; print_r($attributes[0]['values']); die;
        //$product = Coupon::join('categories', 'products.category_id', '=', 'categories.id')->select('products.*', 'categories.name as category_name')->find($id);
        $row = Rating::find($id);
        if($row == null){
            return to_route('admin.ratings');
        }
        
        $data=array('row' => $row);
        return view($this->prefix.'.'.$this->folder.'.form')->with($data);
    }

    public function postData(Request $request){
        $id = trim($request->input('id'));
        $isApproved = trim($request->input('is_approved'));
        $status = trim($request->input('status'));

        //if(empty($id)){
            $validationArray=array(
                'id'=>'required',
                'is_approved'=>'required',
                'status'=>'required',
            );
            
            $this->validate($request, $validationArray);

            DB::beginTransaction();
            //print $price; die;

            $rating = Rating::find($id);
            $rating->is_approved = $isApproved;
            $rating->status = $status;
            $rating->save();
           
            if($rating){
                DB::commit();
                Helper::flashMessage(true, 'Review updated successfully!');
                return to_route('admin.ratings');
            }else{
                DB::rollBack();
                Helper::flashMessage(false, 'Something went wrong');
                return redirect()->back();
            }
        
    }

    public function delete(Request $request){
        $id = trim($request->id);
        $row = Rating::find($id);
        //print 'a'; die;
        if(!$row){
            return to_route('admin.ratings');
        }

        $productCount = Product::where('rating_id',$row->id)->count();
        if($productCount > 0){
            Helper::flashMessage(false, 'Product(s) added to the rating, please remove product from the rating first');
            return redirect()->back();
        }

        $row->delete();
        
        if($row){
            Helper::flashMessage(true, 'Rating deleted successfully!');
            return to_route('admin.ratings');
        }else{
            Helper::flashMessage(false, 'Something went wrong');
            return redirect()->back();
        }
    }

}
