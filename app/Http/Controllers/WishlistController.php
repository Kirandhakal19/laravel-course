<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WishlistController extends Controller
{
    // Show all wishlisted items
    public function index()
    {
        $wishlists = DB::table('wishlists')
            ->join('products', 'wishlists.product_id', '=', 'products.id')
            ->where('wishlists.user_id', Auth::id())
            ->select('products.*')
            ->get();

        return view('grocery.wishlist', compact('wishlists'));
    }

    // Add item to wishlist
    public function add(Product $product)
    {
        $exists = DB::table('wishlists')
            ->where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->exists();

        if (!$exists) {
            DB::table('wishlists')->insert([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect()->back()->with('success', 'Added to wishlist! ❤️');
    }

    // Remove item from wishlist
    public function remove(Product $product)
    {
        DB::table('wishlists')
            ->where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->delete();

        return redirect()->back()->with('success', 'Removed from wishlist.');
    }
}