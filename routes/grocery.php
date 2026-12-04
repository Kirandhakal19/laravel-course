<?php

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
// GROCERY HOMEPAGE (UPDATED with Category Filtering)
Route::get('/grocery', function (Request $request) {
    // Start with active, in-stock products
    $query = Product::where('is_active', true)->inStock();

    // If a category is selected in the URL, filter by it
    if ($request->has('category') && $request->category != 'all') {
        $query->inCategory($request->category);
    }

    $products = $query->latest()->take(12)->get();

    // Get all unique categories currently in the database for the menu
    $categories = Product::where('is_active', true)->distinct()->pluck('category');

    return view('grocery.grocery', compact('products', 'categories'));
})->name('grocery.home');

// ADMIN PRODUCTS PAGE
Route::get('/admin/products', function () {
    $products = Product::all();
    return view('grocery.admin.products', compact('products'));
});

// ADD PRODUCT (Updated to include category and stock!)
Route::post('/admin/products', function (Request $request) {
    Product::create([
        'name' => $request->name,
        'category' => $request->category ?? 'general', // Added category
        'emoji' => $request->emoji,
        'description' => $request->description,
        'price' => $request->price,
        'stock' => $request->stock ?? 10,             // Added stock
    ]);

    return redirect('/admin/products')->with('success', 'Product added successfully!');
});

// DELETE PRODUCT
Route::delete('/admin/products/{product}', function (Product $product) {
    $product->delete();

    return redirect('/admin/products')->with('success', 'Product deleted successfully!');
});
// PRODUCT DETAIL PAGE
Route::get('/product/{product}', function (Product $product) {
    // Get 4 related products from the same category (excluding this one)
    $related = Product::where('category', $product->category)
        ->where('id', '!=', $product->id)
        ->where('is_active', true)
        ->inStock()
        ->take(4)
        ->get();

    return view('grocery.product-detail', compact('product', 'related'));
})->name('product.show');

// CART ROUTES
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');