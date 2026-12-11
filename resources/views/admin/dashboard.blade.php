@extends('admin.layout')

@section('content')
    <h1 class="page-title">Dashboard Overview</h1>
    
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Revenue (Paid)</h3>
            <!-- Fetching directly from the database to bypass route errors -->
            <div class="value">Rs. {{ number_format(\App\Models\Order::where('payment_status', 'paid')->sum('total'), 2) }}</div>
        </div>
        <div class="stat-card orange">
            <h3>Total Orders</h3>
            <div class="value">{{ \App\Models\Order::count() }}</div>
        </div>
        <div class="stat-card blue">
            <h3>Pending Orders</h3>
            <div class="value">{{ \App\Models\Order::where('status', 'pending')->count() }}</div>
        </div>
        <div class="stat-card purple">
            <h3>Total Products</h3>
            <div class="value">{{ \App\Models\Product::count() }}</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Recent Orders</div>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse(\App\Models\Order::with('user')->latest()->take(5)->get() as $order)
                    <tr>
                        <td><strong>#{{ $order->id }}</strong></td>
                        <td>{{ $order->user->name ?? 'Guest' }}</td>
                        <td>{{ $order->created_at->format('M d, Y') }}</td>
                        <td>
                            <span class="badge {{ $order->status }}">
                                {{ strtoupper($order->status) }}
                            </span>
                        </td>
                        <td>Rs. {{ number_format($order->total, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #64748b;">No orders yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection