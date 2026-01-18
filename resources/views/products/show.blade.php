@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="card shadow-sm p-4 mb-5 bg-white rounded">
    <h2 class="card-title mb-3">{{ $product->name }}</h2>
    <p class="card-text"><strong>Price:</strong> ${{ $product->price }}</p>
    <p class="card-text"><strong>Stock:</strong> {{ $product->stock }}</p>
    <p class="card-text"><strong>Category:</strong> {{ $product->category->name ?? 'N/A' }}</p>
    <p class="card-text"><strong>Description:</strong> {{ $product->description ?? 'No description available' }}</p>

    @if($product->stock > 0)
    <form method="POST" action="{{ route('cart.add', $product->id) }}" class="d-flex gap-2 mt-3">
        @csrf
        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control w-auto">
        <button type="submit" class="btn btn-primary">Add to Cart</button>
        <button type="submit" formaction="{{ route('checkout.buy_now', $product->id) }}" class="btn btn-success">Buy Now</button>
    </form>
    @else
    <span class="badge bg-danger mt-3">Out of Stock</span>
    @endif

    <a href="{{ route('products.index') }}" class="btn btn-secondary mt-3">Back to Products</a>
</div>
@endsection