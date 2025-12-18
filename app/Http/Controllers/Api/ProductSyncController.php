<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Sku;

class ProductSyncController extends Controller
{
    private $apiKey = '12345ABC'; // secure key to validate request

    public function updateQuantity(Request $request)
    { 
        if ($request->api_key !== $this->apiKey) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $sku = $request->sku;
        $quantity = $request->quantity;

        $product = Product::where('sku', $sku)->first();

        if ($product) {
            $product->stock = $product->stock+$quantity;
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
}
