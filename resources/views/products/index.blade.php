@extends('layouts.app')

@section('content')
<!-- Flash messages -->
@if(session('success'))
    <div class="mb-4 p-4 bg-green-100 text-green-800 rounded shadow">
        {{ session('success') }}
    </div>
@endif

<h1 class="text-3xl font-bold mb-6 flex justify-between items-center">
    Products

    @auth
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('products.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                + Add Product
            </a>
        @endif
    @endauth
</h1>

@if($products->count() > 0)
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
    @foreach($products as $product)
    <div class="bg-white p-4 rounded shadow hover:shadow-lg transition flex flex-col relative">

        <!-- Product image links to product detail page -->
        <a href="{{ route('products.show', $product) }}">
            <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/placeholder.png') }}" 
                 alt="{{ $product->name }}" class="h-48 w-full object-cover rounded mb-4">
        </a>

        @if($product->stock === 0)
            <span class="absolute top-2 left-2 bg-red-500 text-white px-2 py-1 text-xs rounded">Out of Stock</span>
        @endif

        <h2 class="text-xl font-semibold">
            <a href="{{ route('products.show', $product) }}" class="hover:underline">
                {{ $product->name }}
            </a>
        </h2>
        <p class="text-gray-600 mb-2">{{ $product->description }}</p>
        <p class="font-bold text-lg mb-2">${{ number_format($product->price, 2) }}</p>
        <p class="text-gray-500 mb-4">Stock: {{ $product->stock }}</p>

        @auth
            @if(auth()->user()->role === 'admin')
                <div class="flex gap-2 mt-auto">
                    <a href="{{ route('products.edit', $product) }}" 
                       class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Edit</a>
                    <form action="{{ route('products.destroy', $product) }}" method="POST" 
                          onsubmit="return confirm('Are you sure you want to delete this product?');">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                            Delete
                        </button>
                    </form>
                </div>
            @endif
        @endauth
    </div>
    @endforeach
</div>
@else
    <p class="text-gray-600 mt-4">No products found.</p>
@endif
@endsection
