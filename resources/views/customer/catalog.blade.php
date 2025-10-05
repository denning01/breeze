@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Catalog</h1>

<!-- Flash messages -->
@if(session('success'))
    <div class="p-4 bg-green-100 text-green-800 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="p-4 bg-red-100 text-red-800 rounded mb-4">
        {{ session('error') }}
    </div>
@endif

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
    @foreach($products as $product)
    <div class="bg-white p-4 rounded shadow flex flex-col">
        <!-- Product image -->
        <img src="{{ asset('storage/' . $product->image) }}" class="h-48 w-full object-cover rounded mb-4" alt="{{ $product->name }}">

        <!-- Product details -->
        <h2 class="text-xl font-semibold">{{ $product->name }}</h2>
        <p class="text-gray-600">{{ $product->description }}</p>
        <p class="font-bold">${{ number_format($product->price, 2) }}</p>
        <p class="text-gray-500 mb-2">Stock: {{ $product->stock }}</p>

        <!-- Add to Cart form for customers -->
        @auth
            @if(auth()->user()->role === 'customer')
                @if($product->stock > 0)
                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-auto flex gap-2 items-center">
                        @csrf
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="border p-1 w-20 rounded">
                        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                            Add to Cart
                        </button>
                    </form>
                @else
                    <span class="text-red-500 font-semibold">Out of Stock</span>
                @endif
            @endif
        @endauth
    </div>
    @endforeach
</div>
@endsection
