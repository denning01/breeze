@extends('layouts.app')

@section('content')

<!-- Flash messages -->
@if(session('success'))
    <div class="mb-4 p-4 bg-green-100 text-green-800 rounded shadow">
        {{ session('success') }}
    </div>
@endif

<h1 class="text-2xl font-bold mb-4">Edit Product</h1>

<form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow max-w-lg">
    @csrf
    @method('PUT')

    <!-- Name -->
    <label class="block mb-2 font-semibold">Name</label>
    <input type="text" name="name" class="w-full mb-4 p-2 border rounded @error('name') border-red-500 @enderror" value="{{ old('name', $product->name) }}" required>
    @error('name')
        <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
    @enderror

    <!-- Price -->
    <label class="block mb-2 font-semibold">Price ($)</label>
    <input type="number" name="price" class="w-full mb-4 p-2 border rounded @error('price') border-red-500 @enderror" step="0.01" value="{{ old('price', $product->price) }}" required>
    @error('price')
        <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
    @enderror

    <!-- Stock -->
    <label class="block mb-2 font-semibold">Stock</label>
    <input type="number" name="stock" class="w-full mb-4 p-2 border rounded @error('stock') border-red-500 @enderror" value="{{ old('stock', $product->stock) }}" required>
    @error('stock')
        <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
    @enderror

    <!-- Description -->
    <label class="block mb-2 font-semibold">Description</label>
    <textarea name="description" class="w-full mb-4 p-2 border rounded @error('description') border-red-500 @enderror" rows="4">{{ old('description', $product->description) }}</textarea>
    @error('description')
        <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
    @enderror

    <!-- Current Image -->
    <label class="block mb-2 font-semibold">Current Image</label>
    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-32 w-full object-cover mb-4 rounded">

    <!-- Change Image -->
    <label class="block mb-2 font-semibold">Change Image</label>
    <input type="file" name="image" class="w-full mb-4 p-2 border rounded @error('image') border-red-500 @enderror">
    @error('image')
        <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
    @enderror

    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Update Product</button>
</form>
@endsection
