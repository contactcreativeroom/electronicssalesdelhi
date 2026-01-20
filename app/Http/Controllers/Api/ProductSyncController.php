<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Sku;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Color;
use App\Models\Tax;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\DB;
use Helper;
use Illuminate\Support\Str;

class ProductSyncController extends Controller
{
    private $apiKey;       

    public function  __construct(){
        $this->apiKey = config('constants.ESD_API_KEY');
    }

    public function updateQuantity(Request $request)
    { 
        if ($request->api_key !== $this->apiKey) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $sku = $request->sku;
        $quantity = $request->quantity;

        $product = Product::where('sku', $sku)->first();

        if ($product) {
            //$product->stock = $product->stock+$quantity;
            $product->stock = $quantity;
            $product->save();
            return response()->json(['status' => 'success', 'message' => 'Quantity updated']);
        }

        return response()->json(['status' => 'error', 'message' => 'Product not found']);
    }

    public function minusQuantity(Request $request)
    { 
        if ($request->api_key !== $this->apiKey) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $sku = $request->sku;
        $quantity = $request->quantity ;

        $product = Product::where('sku', $sku)->first();

        if ($product) {
            $product->stock = $product->stock-$quantity;
            $product->save();
            return response()->json(['status' => 'success', 'message' => 'Quantity updated']);
        }

        return response()->json(['status' => 'error', 'message' => 'Product not found']);
    }

    public function addSku(Request $request)
    {
        if ($request->api_key !== $this->apiKey) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $skuCode = $request->sku;

        $sku = Sku::where('code', $skuCode)->first();
        if ($sku) {
            return response()->json(['status' => 'error', 'message' => 'Sku already exists']);
        }

        $sku = new Sku();
        $sku->code = $skuCode;
        $sku->status = 1;
        $sku->save();

        return response()->json(['status' => 'success', 'message' => 'Sku added successfully']);
    }

    public function checkProduct(Request $request){

        if ($request->api_key !== $this->apiKey) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }
        $productNames = $request->product_names;
        $productNames = explode(',', $productNames);
        foreach($productNames as $productName){
            $product = Product::where('name', $productName)->first();
            if (!$product) {

                $this->addProduct();
            }
        }
        return response()->json(['status' => 'success', 'message' => 'Product found']);
    }
   
    public function addProduct(Request $request){
        
        if ($request->api_key !== $this->apiKey) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }
        
       
        
        DB::beginTransaction();
        
        try {
            // Get or set default values from mapping
            $productName = $request->name ?? $request->product_name ?? '';
            $sku = $request->sku ?? $request->model_no ?? $request->code ?? '';
            $quotePrice = $request->quote_price ?? $request->price ?? null;
            $subcategory = $request->subcategory ?? null;
            $brandName = $request->brand ?? null;
            $colorName = $request->color ?? null;
            $inStock = $request->in_stock ?? $request->stock ?? 0;
            $isTaxIncluded = $request->is_tax_included ?? 1;
            // Validate required fields
            if (empty($productName)) {
                return response()->json(['status' => 'error', 'message' => 'Product name is required'], 400);
            }
            
            
            
            // Generate slug from product name
            $slug = Str::slug($productName);
            
            // Determine status based on stock (Active if IN STOCK > 0, In-active if IN STOCK = 0)
            $status = ($inStock > 0) ? 1 : 0;
            
            // Find or get default Tax (GST 18%)
            $tax = Tax::where('tax', 18.00)->where('status', 1)->first();
            if (!$tax) {
                // If GST 18% tax doesn't exist, get first active tax or create default
                $tax = Tax::where('status', 1)->first();
                if (!$tax) {
                    // Create default GST 18% tax if none exists
                    $tax = Tax::create([
                        'name' => 'GST 18%',
                        'tax' => 18.00,
                        'status' => 1
                    ]);
                }
            }
            $taxId = $tax ? $tax->id : null;
            
            // Find or create Brand
            $brandId = null;
            if (!empty($brandName)) {
                $brand = Brand::where('name', $brandName)->first();
                if (!$brand) {
                    $brand = Brand::create([
                        'name' => $brandName,
                        'status' => 1
                    ]);
                }
                $brandId = $brand->id;
            }
            
            // Find or create Color
            $colorId = null;
            if (!empty($colorName)) {
                $color = Color::where('name', $colorName)->first();
                if (!$color) {
                    $color = Color::create([
                        'name' => $colorName,
                        'code' => '#000000' 
                    ]);
                }
                $colorId = $color->id;
            }
            
         
            $product = Product::create([
                'name' => $productName,
                'slug' => $slug,
                'short_description' => '', 
                'description' => 'Product Details', 
                'sku' => $sku,
                'image' => 'esd-logo.png', 
                'price' => $quotePrice,
                'tax_id' => $taxId,
                'is_tax_included' => $isTaxIncluded,
                'brand_id' => $brandId,
                'color_id' => $colorId,
                'stock' => $inStock,
                'min_quantity' => 1,
                'status' => $status,
                'is_variant' => 0,
                'product_type' => 'physical'
            ]);
            
            // Assign category (Subcategory)
            if (!empty($subcategory)) {
                $category = Category::where('name', $subcategory)->where('status', 1)->first();
                if ($category) {
                    ProductCategory::create([
                        'product_id' => $product->id,
                        'category_id' => $category->id
                    ]);
                }
            }
            
            // Add stock log for initial stock
            if ($product->stock > 0) {
                Helper::addStockLog(null, null, $product->id, null, $product->stock, $product->price, 'initial_added', 1, 'Initial Stock quantity added from CRM', 0, null);
            }
            
            DB::commit();
            
            return response()->json([
                'status' => 'success', 
                'message' => 'Product added successfully',
                'product_id' => $product->id
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error', 
                'message' => 'Failed to add product: ' . $e->getMessage()
            ], 500);
        }
    }
}
