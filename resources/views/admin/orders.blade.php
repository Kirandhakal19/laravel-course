@extends('admin.layout')

@section('content')
    <h1 class="page-title">Manage Orders</h1>

    @if(session('success'))
        <div style="background: #dcfce7; color: #16a34a; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: bold;">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer Details</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><strong>#{{ $order->id }}</strong></td>
                        <td>
                            <strong>{{ $order->user->name ?? 'Guest' }}</strong><br>
                            <small style="color: #64748b;">{{ $order->phone }}</small><br>
                            <small style="color: #64748b;">{{ $order->address }}</small>
                        </td>
                        <td>{{ $order->created_at->format('M d, Y h:i A') }}</td>
                        <td><strong>Rs. {{ number_format($order->total, 2) }}</strong></td>
                        <td>
                            <span style="text-transform: uppercase; font-size: 12px; font-weight: bold; color: #64748b;">
                                {{ $order->payment_method }}
                            </span>
                        </td>
                        <td>
                            <!-- Display current status badge -->
                            <span class="badge {{ $order->status }}">
                                {{ strtoupper($order->status) }}
                            </span>
                        </td>
                        <td>
                            <!-- Form to change status -->
                            <form action="{{ route('admin.orders.update', $order) }}" method="POST" style="display: flex; gap: 5px;">
                                @csrf
                                @method('PATCH')
                                <select name="status" style="padding: 5px; border-radius: 4px; border: 1px solid #ccc;">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                <button type="submit" style="background: #197443; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-weight: bold;">Update</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: #64748b; padding: 40px;">No orders found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection