<?php

use App\Http\Resources\CategoryCollecionSimpleResource;
use App\Http\Resources\CategoryCollection;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ProductCollection;
use App\Http\Resources\ProductDebugResource;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('categories/products/{id}', function($id){
    $category = Category::findOrFail($id);
    return new CategoryResource($category);
});
Route::get('categories', function(){
    $categories = Category::all();
    return CategoryResource::collection($categories);
});
Route::get('categories-custom', function (){
    $categories = Category::all();
    return new CategoryCollection($categories);
});
Route::get('categories-custom-simple', function(){
    $categories = Category::all();
    return new CategoryCollecionSimpleResource($categories);
});
Route::get('/products/{id}', function ($id) {
    $product = Product::find($id);
    $product->load('category');
    return (new ProductResource($product))->response()->header('Author', 'Earl Dev');
});
Route::get('products', function(){
    $product = Product::all();
    return new ProductCollection($product);
});
Route::get('products', function(){
    $product = Product::with('category')->get();
    return new ProductCollection($product);
});
Route::get('/products-paging', function (Request $request){
    $page = $request->get('page', 1);
    $products = Product::paginate(perPage: 2, page: $page);
    return new ProductCollection($products);
});
Route::get("product-debug/{id}", function($id){
    $product = Product::find($id);

    return new ProductDebugResource($product);
});
