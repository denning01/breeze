@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
    <!-- Flash messages -->
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded shadow">
            {{ session('success') }}
        </div>
    @endif

    <!-- Product image -->
    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-96 object-cover rounded mb-4">

    <!-- Product details -->
    <h1 class="text-2xl font-bold mb-2">{{ $product->name }}</h1>
    <p class="text-gray-700 mb-2">{{ $product->description }}</p>
    <p class="font-bold text-xl mb-4">${{ number_format($product->price, 2) }}</p>
    <p class="text-gray-500 mb-4">Stock: {{ $product->stock }}</p>

    @auth
        @if(auth()->user()->role === 'customer')
            @if($product->stock > 0)
                <!-- Add to cart form -->
                <form action="{{ route('checkout') }}" method="POST" class="flex items-center gap-2 mt-4">
                    @csrf
                    <label for="qty-{{ $product->id }}" class="font-semibold">Quantity:</label>
                    <input type="number" name="cart[{{ $product->id }}]" id="qty-{{ $product->id }}" value="1" min="1" max="{{ $product->stock }}" class="border p-1 w-20 rounded">
                    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                        Add to Cart
                    </button>
                </form>
            @else
                <p class="text-red-500 font-semibold mt-4">Out of Stock</p>
            @endif
        @endif
    @endauth

    @guest
        <p class="mt-4 text-gray-700">
            Please <a href="{{ route('login') }}" class="text-blue-500 hover:underline">login</a> to purchase this product.
        </p>
    @endguest
</div>
@endsection
