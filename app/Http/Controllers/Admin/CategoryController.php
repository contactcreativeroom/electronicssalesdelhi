<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;


use App\Models\Category;
use App\Models\ProductCategory;
//use Hamcrest\Core\SetTest;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

use App\Http\Requests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Helper;
use Session;
use DB;
use Mail;
use Hash;
use Image;


class CategoryController extends Controller
{
    private $pagerecords;
    private $prefix = 'admin';
    private $folder = 'category';

    public function __construct(){
    	$this->middleware('admin');
        $this->pagerecords = config('constants.ADMIN_PAGE_RECORDS');
    }

    public function list(Request $request){
        //$page = isset($request->page) ? $request->page : 1;
        $page = $request->page;

        $rows = Category::paginate($this->pagerecords, ['*'], 'page', $page);
        $data=array('rows'=>$rows);
        return view($this->prefix.'.'.$this->folder.'.list')->with($data);
    }
    public function add(){
        $categories = Helper::getCategories();
        $data=array('categories'=>$categories);
        return view($this->prefix.'.'.$this->folder.'.form')->with($data);
    }
    public function edit($id){
        $row = Category::where('id',$id)->first();
        $categories = Helper::getCategories();
        $data=array('row'=>$row, 'categories'=>$categories);
        return view($this->prefix.'.'.$this->folder.'.form')->with($data);
    }
    public function postData(Request $request){
        $id = trim($request->input('id'));
        $name = trim($request->input('name'));
        $categoryID = $request->input('parent_category_id') ? $request->input('parent_category_id') : null;
        $image = $request->file('image');
        $status = trim($request->input('status'));

        if($categoryID != null){
            $categoryDetails = Category::find($categoryID);
            if($categoryDetails){
                $level = $categoryDetails->level;
            }else{
                $level = 1;    
            }
            $level++;
        }else{
            $level = 0;
        } 
            
        //print $level; die;
        //die;
            
        $validationArray=array(
            'image' => 'image|mimes:jpeg,jpg,png',
            'status'=>'required|boolean'
        );

        if(empty($id)){
            //$validationArray['name'] = 'required|unique:categories,name,';  
            $validationArray['name'] = 'required|unique:categories,name,NULL,id,deleted_at,NULL';  
        }else{
            //$validationArray['name'] = 'required|unique:categories,name,'.$id;
            $validationArray['name'] = 'required|unique:categories,name,'.$id.',id,deleted_at,NULL';
        }

        $this->validate($request, $validationArray);

        
        if(empty($id)){

            $category=Category::create(['name' => $name, 'parent_category_id' => $categoryID, 'level' => $level, 'status' => $status, 'is_approved' => true]);
        
        }else{
            $category=Category::find($id);
            $category->name = $name;
            $category->parent_category_id = $categoryID;
            $category->level = $level;
            $category->status = $status;
            $category->save();
        }

        $operation = empty($id) ? 'add' : 'update';
        
        if(isset($image)){
            // image, model, directory, is_directory_id, add_or_update, column_name ,is_column_update, is_thumb, delete_prev_image, sub_folder_id
            Helper::uploadImage($image, $category, 'categories', true, $operation, 'image', true, true, true, false);
        }

        if($category){
            if(empty($id)){
                Helper::flashMessage(true, 'Category added successfully!');
                return to_route('admin.categories');
            }else{
                Helper::flashMessage(true, 'Category updated successfully!');
                return redirect()->back();
            }
        }else{
            Helper::flashMessage(false,'Something went wrong');
            return redirect()->back();
        }

    }

    public function delete(Request $request){
        $id = trim($request->id);
        $row = Category::find($id);
        //print 'a'; die;
        if(!$row){
            return to_route('admin.categories');
        }

        $productCount = ProductCategory::where('category_id',$row->id)->count();
        if($productCount > 0){
            Helper::flashMessage(false, 'Product(s) added to the category, please remove prooduct from the category first');
            return redirect()->back();
        }

        $row->delete();
        
        if($row){
            Helper::flashMessage(true, 'Category deleted successfully!');
            return to_route('admin.categories');
        }else{
            Helper::flashMessage(false, 'Something went wrong');
            return redirect()->back();
        }
    }

    
}