<?php

use App\Http\Controllers\Api\ProductController;
use App\Http\Middleware\ApiKey;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('health', fn () => ['status' => 'ok']);
Route::middleware(ApiKey::class)->group(function () {
    Route::apiResource('products', ProductController::class);
    Route::get('products/{product}/price', fn (Product $product) => ['price' => $product->price]);
});
