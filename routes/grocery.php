<?php

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// GROCERY HOMEPAGE
Route::get('/grocery', function () {
    $products = Product::where('is_active', true)
        ->latest()
        ->get();

    return view('grocery.grocery', compact('products'));
});

// ADMIN PRODUCTS PAGE
Route::get('/admin/products', function () {
    $products = Product::all();
    return view('grocery.admin.products', compact('products'));
});

// ADD PRODUCT
Route::post('/admin/products', function (Request $request) {
    Product::create([
        'name' => $request->name,
        'emoji' => $request->emoji,
        'description' => $request->description,
        'price' => $request->price,
    ]);

    return redirect('/admin/products')->with('success', 'Product added successfully!');
});

// DELETE PRODUCT
Route::delete('/admin/products/{product}', function (Product $product) {
    $product->delete();

    return redirect('/admin/products')->with('success', 'Product deleted successfully!');
});