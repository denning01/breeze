@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Add New Product</h1>

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf

    <div>
        <label>Name</label>
        <input type="text" name="name" class="border p-2 w-full" value="{{ old('name') }}" required>
    </div>

    <div>
        <label>Price</label>
        <input type="number" name="price" class="border p-2 w-full" value="{{ old('price') }}" step="0.01" required>
    </div>

    <div>
        <label>Stock</label>
        <input type="number" name="stock" class="border p-2 w-full" value="{{ old('stock') }}" required>
    </div>

    <div>
        <label>Description</label>
        <textarea name="description" class="border p-2 w-full">{{ old('description') }}</textarea>
    </div>

    <div>
        <label>Image</label>
        <input type="file" name="image" class="border p-2 w-full">
    </div>

    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Add Product</button>
</form>
@endsection
