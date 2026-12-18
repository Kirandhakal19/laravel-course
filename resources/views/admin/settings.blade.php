@extends('admin.layout')

@section('content')
    <h1 class="page-title">Shipping Settings</h1>

    <div class="card" style="max-width: 600px; padding: 30px;">
        @if(session('success'))
            <div style="background: #dcfce7; color: #16a34a; padding: 10px; border-radius: 6px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="font-weight: bold; display: block; margin-bottom: 8px;">Standard Shipping Fee (Rs.)</label>
                <input type="number" name="shipping_fee" value="{{ $shippingFee }}" required
                       style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="font-weight: bold; display: block; margin-bottom: 8px;">Free Shipping Threshold (Rs.)</label>
                <input type="number" name="free_shipping_threshold" value="{{ $freeThreshold }}" required
                       style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px;">
                <p style="color: #64748b; font-size: 13px; margin-top: 5px;">Orders above this amount get free shipping.</p>
            </div>

            <button type="submit" style="background: #197443; color: white; padding: 12px 20px; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;">
                Save Settings
            </button>
        </form>
    </div>
@endsection