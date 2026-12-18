<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $order->id }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #333; font-size: 14px; }
        .header { text-align: center; border-bottom: 2px solid #197443; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { color: #197443; margin: 0; }
        .info-table { width: 100%; margin-bottom: 20px; }
        .info-table td { padding: 5px; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .items-table th, .items-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .items-table th { background: #f4f4f4; }
        .total-section { text-align: right; font-size: 18px; font-weight: bold; color: #197443; }
        .footer { text-align: center; margin-top: 50px; color: #888; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>FreshMart Grocery Store</h1>
        <p>Kathmandu, Nepal | hello@freshmart.com</p>
    </div>

    <table class="info-table">
        <tr>
            <td><strong>Invoice #:</strong> {{ $order->id }}</td>
            <td><strong>Date:</strong> {{ $order->created_at->format('M d, Y') }}</td>
        </tr>
        <tr>
            <td><strong>Customer:</strong> {{ $order->user->name ?? 'Guest' }}</td>
            <td><strong>Phone:</strong> {{ $order->phone }}</td>
        </tr>
        <tr>
            <td colspan="2"><strong>Delivery Address:</strong> {{ $order->address }}</td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product->name ?? 'Product' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>Rs. {{ number_format($item->price, 2) }}</td>
                    <td>Rs. {{ number_format($item->price * $item->quantity, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-section">
        Total Amount: Rs. {{ number_format($order->total, 2) }}
    </div>

    <div class="footer">
        <p>Payment Method: {{ strtoupper($order->payment_method) }} ({{ ucfirst($order->payment_status) }})</p>
        <p>Thank you for shopping with FreshMart!</p>
    </div>
</body>
</html>