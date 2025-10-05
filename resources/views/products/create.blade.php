@extends('layouts.app')

@section('content')

<!-- Flash messages -->
@if(session('success'))
    <div class="mb-4 p-4 bg-green-100 text-green-800 rounded shadow">
        {{ session('success') }}
    </div>
@endif

<h1 class="text-2xl font-bold mb-4">Add New Product</h1>

<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow max-w-lg">
    @csrf

    <!-- Name -->
    <label class="block mb-2 font-semibold">Name</label>
    <input type="text" name="name" class="w-full mb-4 p-2 border rounded @error('name') border-red-500 @enderror" value="{{ old('name') }}" required>
    @error('name')
        <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
    @enderror

    <!-- Price -->
    <label class="block mb-2 font-semibold">Price ($)</label>
    <input type="number" name="price" class="w-full mb-4 p-2 border rounded @error('price') border-red-500 @enderror" step="0.01" value="{{ old('price') }}" required>
    @error('price')
        <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
    @enderror

    <!-- Stock -->
    <label class="block mb-2 font-semibold">Stock</label>
    <input type="number" name="stock" class="w-full mb-4 p-2 border rounded @error('stock') border-red-500 @enderror" value="{{ old('stock') }}" required>
    @error('stock')
        <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
    @enderror

    <!-- Description -->
    <label class="block mb-2 font-semibold">Description</label>
    <textarea name="description" class="w-full mb-4 p-2 border rounded @error('description') border-red-500 @enderror" rows="4">{{ old('description') }}</textarea>
    @error('description')
        <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
    @enderror

    <!-- Image -->
    <label class="block mb-2 font-semibold">Image</label>
    <input type="file" name="image" class="w-full mb-4 p-2 border rounded @error('image') border-red-500 @enderror">
    @error('image')
        <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
    @enderror

    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Add Product</button>
</form>
@endsection
