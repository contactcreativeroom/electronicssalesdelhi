<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductSyncController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::post('/update_quantity', [ProductSyncController::class, 'updateQuantity']);
Route::post('/minus_quantity', [ProductSyncController::class, 'minusQuantity']);
Route::post('/plus_quantity', [ProductSyncController::class, 'plusQuantity']);
Route::post('/add-sku', [ProductSyncController::class, 'addSku']);
Route::post('/add-product', [ProductSyncController::class, 'addProduct']);
Route::post('/product-sync', [ProductSyncController::class, 'syncProduct']);