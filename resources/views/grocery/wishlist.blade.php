<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Wishlist | FreshMart</title>
    <style>
        body { background: #f7f9f5; font-family: Arial; margin: 0; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; }
        .card { background: white; padding: 15px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); text-align: center; }
        .card img { height: 120px; object-fit: contain; }
        .btn { background: #197443; color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; display: inline-block; margin-top: 10px; border: none; cursor: pointer;}
        .btn-remove { background: #c0392b; }
    </style>
</head>
<body>
    <div class="container">
        <h2 style="color: #197443;">My Wishlist ❤️</h2>
        
        @if($wishlists->isEmpty())
            <p>Your wishlist is empty. <a href="{{ route('grocery.home') }}">Go shopping!</a></p>
        @else
            <div class="grid">
                @foreach($wishlists as $item)
                    <div class="card">
                        <img src="{{ asset($item->image) }}" alt="{{ $item->name }}">
                        <h4>{{ $item->name }}</h4>
                        <p>Rs. {{ number_format($item->price, 2) }}</p>
                        
                        <a href="{{ route('product.show', $item->id) }}" class="btn">View Product</a>
                        
                        <form action="{{ route('wishlist.remove', $item->id) }}" method="POST" style="margin-top: 5px;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-remove">Remove</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</body>
</html>