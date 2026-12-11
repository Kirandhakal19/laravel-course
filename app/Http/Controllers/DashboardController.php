<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        // Get the logged-in user's recent orders
        $orders = Order::where('user_id', auth()->id())->latest()->take(5)->get();
        
        // Return the grocery dashboard view
        return view('grocery.dashboard', compact('orders'));
    }
}