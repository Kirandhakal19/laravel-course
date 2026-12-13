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

    <!-- CHARTS SECTION START -->
    <div style="display: flex; gap: 20px; margin-top: 30px; margin-bottom: 30px; flex-wrap: wrap;">
        <div style="flex: 2; min-width: 300px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <h3 style="margin-top: 0; margin-bottom: 20px; font-size: 18px; color: #26352a;">Sales Trend (Last 7 Days)</h3>
            <canvas id="salesChart" height="100"></canvas>
        </div>

        <div style="flex: 1; min-width: 300px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <h3 style="margin-top: 0; margin-bottom: 20px; font-size: 18px; color: #26352a;">Products by Category</h3>
            <canvas id="categoryChart" height="200"></canvas>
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
            <script>
        window.onload = function() {
            // 1. Sales Trend Chart
            const salesCtx = document.getElementById('salesChart');
            if (salesCtx) {
                new Chart(salesCtx.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: {!! json_encode($salesLabels) !!},
                        datasets: [{
                            label: 'Revenue (Rs.)',
                            data: {!! json_encode($salesData) !!},
                            borderColor: '#197443',
                            backgroundColor: 'rgba(25, 116, 67, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
                });
            }

            // 2. Category Doughnut Chart
            const catCtx = document.getElementById('categoryChart');
            if (catCtx) {
                new Chart(catCtx.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: {!! json_encode($categoryLabels) !!},
                        datasets: [{
                            data: {!! json_encode($categoryData) !!},
                            backgroundColor: ['#197443', '#e4f4d8', '#f39c12', '#e74c3c', '#3498db', '#9b59b6'],
                            borderWidth: 1
                        }]
                    },
                    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
                });
            }
        };
    </script>
@endsection