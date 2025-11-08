<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Banner;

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

class BannerController extends Controller
{   
    private $pagerecords;
    private $prefix = 'admin';
    private $folder = 'banner';

    public function  __construct(){
        $this->middleware('auth:admin');
        $this->pagerecords = config('constants.ADMIN_PAGE_RECORDS');
    }

    
    public function list(Request $request){ 
        $page = $request->page;
        $rows = Banner::latest()->paginate($this->pagerecords, ['*'], 'page', $page);
        //print '<pre>'; print_r($rows); die;
        $data=array('rows'=>$rows);
        return view($this->prefix.'.'.$this->folder.'.list')->with($data);
    }

    public function add(){        
        $categories = Helper::getCategories();
        return view($this->prefix.'.'.$this->folder.'.form');
    }

    public function edit($id){
        //print '<pre>'; print_r($attributes[0]['values']); die;
        //$product = Coupon::join('categories', 'products.category_id', '=', 'categories.id')->select('products.*', 'categories.name as category_name')->find($id);
        $row = Banner::find($id);
        if($row == null){
            return to_route('admin.banners');
        }
        
        $data=array('row' => $row);
        return view($this->prefix.'.'.$this->folder.'.form')->with($data);
    }

    public function postData(Request $request){
        $id = trim($request->input('id'));
        $topTitle = trim($request->input('top_title'));
        $title = trim($request->input('title'));
        $subTitle = trim($request->input('sub_title'));
        $image = $request->file('image');
        $description = trim($request->input('description'));
        $buttonName = trim($request->input('button_name'));
        $buttonLink = trim($request->input('button_link'));
        $serial = trim($request->input('serial'));
        $status = trim($request->input('status'));

        //if(empty($id)){
            $validationArray=array(
                'top_title'=>'',
                'title'=>'required',
                'sub_title'=>'required',
                'description'=>'required',
                'button_name'=>'',
                'button_link'=>'',
                'serial'=>'',
                'status'=>'required'
            );

            if(empty($id)){
                $validationArray['image']='required|mimes:jpeg,jpg,png';
                //'images'=>'required|array',
            }else{
                $validationArray['image']='mimes:jpeg,jpg,png';
            }
            
            $this->validate($request, $validationArray);

            DB::beginTransaction();
            //print $price; die;

            if(empty($id)){
                $insertRow = ['top_title'=>$topTitle, 'title'=>$title, 'sub_title'=>$subTitle, 'description'=>$description, 'button_name'=>$buttonName, 'button_link'=>$buttonLink, 'serial'=>$serial, 'status'=>$status];
                $banner = Banner::create($insertRow);
            }else{
                $banner = Banner::find($id);
                $banner->top_title = $topTitle;
                $banner->title = $title;
                $banner->sub_title = $subTitle;
                $banner->description = $description;
                $banner->button_name = $buttonName;
                $banner->button_link = $buttonLink;
                $banner->serial = $serial;
                $banner->status = $status;
                $banner->save();
            }

            $operation = empty($id) ? 'add' : 'update';

            // add banner images here start
            if(isset($image)){
                // image, model, directory, is_directory_id, add_or_update, column_name ,is_column_update, is_thumb, delete_prev_image, sub_folder_id
                Helper::uploadImage($image, $banner, 'banners', true, $operation, 'image', true, false, true, false);
            }
           
            if($banner){
                DB::commit();
                if(empty($id)){
                    Helper::flashMessage(true, 'Banner added successfully!');
                    return to_route('admin.banners');
                }else{
                    Helper::flashMessage(true, 'Banner updated successfully!');
                    return redirect()->back();
                }
            }else{
                DB::rollBack();
                Helper::flashMessage(false, 'Something went wrong');
                return redirect()->back();
            }
        
    }

    public function delete(Request $request){
        $id = trim($request->id);
        // $validationArray=array(
        //     'id'=>'required'
        // );
        // $this->validate($request, $validationArray);
        $row = Banner::find($id);
        //print 'a'; die;
        if(!$row){
            return to_route('admin.banners');
        }
        
        $row->delete();
        
        if($row){
            Helper::flashMessage(true, 'Banner deleted successfully!');
            return to_route('admin.banners');
        }else{
            Helper::flashMessage(false, 'Something went wrong');
            return redirect()->back();
        }
    }

}
