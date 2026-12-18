<?php

use App\Models\Product;
use App\Models\Order;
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

// USER DASHBOARD (
Route::get('/dashboard', function () {
    $orders = Order::where('user_id', auth()->id())->latest()->take(5)->get();
    return view('grocery.dashboard', compact('orders'));
})->middleware(['auth'])->name('dashboard');
// GROCERY HOMEPAGE
Route::get('/grocery', function (Request $request) {
    // 1. Normal Products
    $query = Product::where('is_active', true)->inStock();
    if ($request->has('category') && $request->category != 'all') {
        $query->inCategory($request->category);
    }
    $products = $query->latest()->take(12)->get();
    $categories = Product::where('is_active', true)->distinct()->pluck('category');

    // 2. Featured Products
    $featuredProducts = Product::where('is_featured', 1)
        ->where('is_active', 1)
        ->take(6)
        ->get();

    // 3. Popular Products
    $popularProducts = Product::where('is_active', true)
        ->inStock()
        ->withCount(['orderItems as total_sold' => function ($query) {
            $query->select(\Illuminate\Support\Facades\DB::raw('sum(quantity)'));
        }])
        ->orderBy('total_sold', 'desc')
        ->take(4)
        ->get();

    return view('grocery.grocery', compact('products', 'categories', 'featuredProducts', 'popularProducts'));
})->name('grocery.home');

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
    Route::get('/payment/esewa/success', [CheckoutController::class, 'esewaSuccess'])->name('payment.esewa.success');
    Route::get('/payment/esewa/failure', [CheckoutController::class, 'esewaFailure'])->name('payment.esewa.failure');
     Route::get('/wishlist', [\App\Http\Controllers\WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/add/{product}', [\App\Http\Controllers\WishlistController::class, 'add'])->name('wishlist.add');
    Route::delete('/wishlist/remove/{product}', [\App\Http\Controllers\WishlistController::class, 'remove'])->name('wishlist.remove');
    // PROFILE ROUTES
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CHECKOUT
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
    
    // MY ORDERS
    Route::get('/my-orders', function () {
        $orders = Order::where('user_id', auth()->id())->latest()->get();
        return view('grocery.my-orders', compact('orders'));
    })->name('orders.index');
}); 
        // DOWNLOAD INVOICE
    Route::get('/order/{order}/invoice', function (Order $order) {
        if ($order->user_id !== auth()->id() && !auth()->user()->is_admin) {
            abort(403);
        }
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('grocery.invoice', compact('order'));
        return $pdf->download('FreshMart-Invoice-' . $order->id . '.pdf');
    })->name('order.invoice');

Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {
    
    // 1. Admin Dashboard
    Route::get('/dashboard', function () {
        // Variables match your view exactly
        $totalSales = Order::where('payment_status', 'paid')->sum('total');
        $totalOrders = Order::count();
        $totalProducts = Product::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $recentOrders = Order::with('user')->latest()->take(5)->get();
                // --- CHART DATA START ---
        $salesData = [];
        $salesLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $salesLabels[] = $date->format('M d');
            $salesData[] = Order::whereDate('created_at', $date)->sum('total');
        }
                $categories = Product::select('category', \Illuminate\Support\Facades\DB::raw('count(*) as count'))
            ->groupBy('category')
            ->pluck('count', 'category');
        
        $categoryLabels = $categories->keys();
        $categoryData = $categories->values();

        return view('admin.dashboard', compact(
            'totalSales', 'totalOrders', 'totalProducts', 'pendingOrders', 'recentOrders',
            'salesLabels', 'salesData', 'categoryLabels', 'categoryData'
        ));
    })->name('admin.dashboard');
        // 3. Manage Orders
    Route::get('/orders', function () {
        $orders = Order::with('user')->latest()->get();
        return view('admin.orders', compact('orders'));
    })->name('admin.orders.index');

    // 4. Update Order Status
    Route::patch('/orders/{order}/status', function (Request $request, Order $order) {
        $order->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'Order status updated!');
    })->name('admin.orders.update');

    // 2. Manage Products
    Route::get('/products', function () {
        $products = Product::all();
        return view('admin.products', compact('products'));
    })->name('admin.products.index');

    // 3. Add Product
        // 3. Add Product
    Route::post('/products', function (Request $request) {
        // 1. Validate the incoming data
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048' // Max 2MB
        ]);

        // 2. Handle the Image Upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            // Create a unique name like: 1700000000_apple.jpg
            $imageName = time() . '_' . $image->getClientOriginalName();
            // Move the image to public/images/grocery
            $image->move(public_path('images/grocery'), $imageName);
            // The path we save to the database
            $imagePath = 'images/grocery/' . $imageName;
        }

        // 3. Save to Database
        Product::create([
            'name' => $request->name,
            'category' => $request->category,
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description,
            'image' => $imagePath, 
            'is_active' => true,
        ]);

        return redirect()->back()->with('success', 'Product added successfully!');
    })->name('admin.products.store');

    // 4. Delete Product
    Route::delete('/products/{product}', function (Product $product) {
        $product->delete();
        return redirect()->back()->with('success', 'Product deleted successfully!');
    })->name('admin.products.destroy');
        // ADMIN SHIPPING SETTINGS
    Route::get('/settings', function () {
        $shippingFee = \App\Models\Setting::get('shipping_fee', 100);
        $freeThreshold = \App\Models\Setting::get('free_shipping_threshold', 1000);
        return view('admin.settings', compact('shippingFee', 'freeThreshold'));
    })->name('admin.settings');

    Route::post('/settings', function (Request $request) {
        $request->validate([
            'shipping_fee' => 'required|numeric|min:0',
            'free_shipping_threshold' => 'required|numeric|min:0',
        ]);
        \App\Models\Setting::set('shipping_fee', $request->shipping_fee);
        \App\Models\Setting::set('free_shipping_threshold', $request->free_shipping_threshold);
        return redirect()->back()->with('success', 'Settings updated!');
    })->name('admin.settings.update');
});