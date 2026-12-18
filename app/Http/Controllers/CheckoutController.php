<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderConfirmation;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('grocery.home')->with('error', 'Your cart is empty!');
        }

        $subtotal = 0;
        foreach($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $shippingFee = \App\Models\Setting::get('shipping_fee', 100);
        $freeThreshold = \App\Models\Setting::get('free_shipping_threshold', 1000);

        $shipping = ($subtotal >= $freeThreshold) ? 0 : $shippingFee;
        $total = $subtotal + $shipping;

        return view('grocery.checkout', compact('cart', 'total', 'subtotal', 'shipping'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'address' => 'required|string|max:500',
            'phone' => 'required|string|max:20',
            'payment_method' => 'required|in:cod,esewa,khalti',
        ]);

        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('grocery.home');
        }

        $subtotal = 0;
        foreach($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $shippingFee = \App\Models\Setting::get('shipping_fee', 100);
        $freeThreshold = \App\Models\Setting::get('free_shipping_threshold', 1000);

        $shipping = ($subtotal >= $freeThreshold) ? 0 : $shippingFee;
        $total = $subtotal + $shipping;

        try {
            DB::beginTransaction();

            // 1. Create the Order
            $order = Order::create([
                'user_id' => auth()->id(),
                'total' => $total,
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'payment_status' => 'unpaid',
                'address' => $request->address,
                'phone' => $request->phone,
            ]);

            // 2. Create Order Items & Reduce Stock
            foreach($cart as $id => $item) {
                $product = Product::findOrFail($id);
                
                // Check if enough stock is available
                if (!$product->reduceStock($item['quantity'])) {
                    throw new \Exception("Not enough stock for {$product->name}");
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }

            DB::commit();

            // Send Order Confirmation Email
            if ($order->user && $order->user->email) {
                Mail::to($order->user->email)->send(new OrderConfirmation($order));
            }

            // Clear the cart
            session()->forget('cart');

            // --- ESEWA FLOW ADDED HERE ---
            if ($request->payment_method === 'esewa') {
                $amount = $order->total;
                $tax_amount = 0;
                $total_amount = $amount + $tax_amount;
                $transaction_uuid = $order->id;
                $product_code = "EPAYTEST"; // Sandbox Code
                $product_service_charge = 0;
                $product_delivery_charge = 0;
                $success_url = route('payment.esewa.success');
                $failure_url = route('payment.esewa.failure');
                $signed_field_names = "total_amount,transaction_uuid,product_code";
                
                // Generate Signature for eSewa v2
                $message = "total_amount=$total_amount,transaction_uuid=$transaction_uuid,product_code=$product_code";
                $secret = "8gBm/:&EnhH.1/q"; // Sandbox Secret Key
                $signature = base64_encode(hash_hmac('sha256', $message, $secret, true));

                $esewaUrl = "https://rc-epay.esewa.com.np/api/epay/main/v2/form";

                // Redirect to eSewa
                return response()->view('grocery.esewa-redirect', compact(
                    'amount', 'tax_amount', 'total_amount', 'transaction_uuid', 
                    'product_code', 'product_service_charge', 'product_delivery_charge', 
                    'success_url', 'failure_url', 'signed_field_names', 'signature', 'esewaUrl'
                ));
            }
            // -----------------------------

            return redirect()->route('checkout.success', $order->id);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function success(Order $order)
    {
        // Security check: Make sure the logged-in user owns this order
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        return view('grocery.order-success', compact('order'));
    }

    // --- NEW ESEWA CALLBACK METHODS ADDED BELOW ---

    public function esewaSuccess(Request $request)
    {
        $data = json_decode(base64_decode($request->data), true);
        
        $orderId = $data['transaction_uuid'];
        $order = Order::findOrFail($orderId);

        // Verify payment with eSewa Sandbox
        $url = "https://rc-epay.esewa.com.np/api/epay/transaction/status/?product_code=EPAYTEST&total_amount=" . $order->total . "&transaction_uuid=" . $order->id;
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);
        $result = json_decode($response, true);

        if (isset($result['status']) && $result['status'] === 'COMPLETE') {
            $order->update([
                'payment_status' => 'paid',
                'status' => 'processing',
                'transaction_id' => $data['transaction_code']
            ]);
            return redirect()->route('checkout.success', $order->id)->with('success', 'Payment successful via eSewa!');
        }

        return redirect()->route('checkout.index')->with('error', 'eSewa payment verification failed.');
    }

    public function esewaFailure()
    {
        return redirect()->route('checkout.index')->with('error', 'Payment was cancelled or failed.');
    }
}