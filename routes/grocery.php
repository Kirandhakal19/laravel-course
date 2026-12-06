<?php

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\PasswordController;

// DASHBOARD ROUTE
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// GROCERY HOMEPAGE
Route::get('/grocery', function (Request $request) {
    $query = Product::where('is_active', true)->inStock();

    if ($request->has('category') && $request->category != 'all') {
        $query->inCategory($request->category);
    }

    $products = $query->latest()->take(12)->get();
    $categories = Product::where('is_active', true)->distinct()->pluck('category');

    return view('grocery.grocery', compact('products', 'categories'));
})->name('grocery.home');

// ADMIN PRODUCTS PAGE
Route::get('/admin/products', function () {
    $products = Product::all();
    return view('grocery.admin.products', compact('products'));
});

// ADD PRODUCT
Route::post('/admin/products', function (Request $request) {
    Product::create([
        'name' => $request->name,
        'category' => $request->category ?? 'general',
        'emoji' => $request->emoji,
        'description' => $request->description,
        'price' => $request->price,
        'stock' => $request->stock ?? 10,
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


// AUTHENTICATION & PROFILE ROUTES
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)->name('verification.notice');
    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])->middleware('throttle:6,1')->name('verification.send');
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])->name('password.confirm');
    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);
    Route::put('password', [PasswordController::class, 'update'])->name('password.update');
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    
    // ADDED PROFILE ROUTES HERE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CHECKOUT
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
});