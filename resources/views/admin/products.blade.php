@extends('admin.layout')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1 class="page-title" style="margin: 0;">Manage Products</h1>
        <button onclick="document.getElementById('addProductForm').style.display='block'" style="background: #197443; color: white; padding: 10px 20px; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;">
            + Add New Product
        </button>
    </div>

    @if(session('success'))
        <div style="background: #dcfce7; color: #16a34a; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: bold;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Add Product Form (Hidden by default) -->
    <div id="addProductForm" class="card" style="display: none; padding: 25px; margin-bottom: 30px;">
        <h3 style="margin-top: 0; margin-bottom: 20px;">Add New Product</h3>
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="font-weight: bold; font-size: 14px;">Product Name</label>
                    <input type="text" name="name" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; margin-top: 5px;">
                </div>
                <div>
                    <label style="font-weight: bold; font-size: 14px;">Category</label>
                    <input type="text" name="category" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; margin-top: 5px;" placeholder="e.g. fruits, dairy">
                </div>
                <div>
                    <label style="font-weight: bold; font-size: 14px;">Price (Rs.)</label>
                    <input type="number" step="0.01" name="price" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; margin-top: 5px;">
                </div>
                <div>
                    <label style="font-weight: bold; font-size: 14px;">Stock Quantity</label>
                    <input type="number" name="stock" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; margin-top: 5px;">
                </div>
            </div>
                        <div style="margin-bottom: 20px;">
                <label style="font-weight: bold; font-size: 14px;">Product Image</label>
                <input type="file" name="image" accept="image/*" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; margin-top: 5px; background: #f9f9f9;">
                <small style="color: #666; display: block; margin-top: 5px;">Upload a JPG, PNG, or WEBP. Max 2MB.</small>
            </div>
            <button type="submit" style="background: #197443; color: white; padding: 12px 25px; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;">Save Product</button>
            <button type="button" onclick="document.getElementById('addProductForm').style.display='none'" style="background: #ccc; color: #333; padding: 12px 25px; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; margin-left: 10px;">Cancel</button>
        </form>
    </div>

    <!-- Product List -->
    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                @if($product->image)
                                    <img src="{{ asset($product->image) }}" style="width: 40px; height: 40px; border-radius: 4px; object-fit: cover;">
                                @else
                                    <span style="font-size: 24px;">{{ $product->emoji ?? '🛒' }}</span>
                                @endif
                                <strong>{{ $product->name }}</strong>
                            </div>
                        </td>
                        <td style="text-transform: capitalize;">{{ $product->category }}</td>
                        <td>Rs. {{ number_format($product->price, 2) }}</td>
                        <td>
                            <span class="badge {{ $product->stock > 0 ? 'paid' : 'pending' }}">
                                {{ $product->stock }} in stock
                            </span>
                        </td>
                        <td>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: #ef4444; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-weight: bold;">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection