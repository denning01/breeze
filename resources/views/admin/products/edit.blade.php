@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Edit Product</h1>

<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf
    @method('PUT')

    <div>
        <label>Name</label>
        <input type="text" name="name" class="border p-2 w-full" value="{{ old('name', $product->name) }}" required>
    </div>

    <div>
        <label>Price</label>
        <input type="number" name="price" class="border p-2 w-full" value="{{ old('price', $product->price) }}" step="0.01" required>
    </div>

    <div>
        <label>Stock</label>
        <input type="number" name="stock" class="border p-2 w-full" value="{{ old('stock', $product->stock) }}" required>
    </div>

    <div>
        <label>Description</label>
        <textarea name="description" class="border p-2 w-full">{{ old('description', $product->description) }}</textarea>
    </div>

    <div>
        <label>Current Image</label>
        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" class="h-32 mb-2">
        @endif
        <input type="file" name="image" class="border p-2 w-full">
    </div>

    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Update Product</button>
</form>
@endsection
