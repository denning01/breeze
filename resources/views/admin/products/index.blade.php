@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Manage Products</h1>

@if(session('success'))
    <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
        {{ session('success') }}
    </div>
@endif

<a href="{{ route('admin.products.create') }}" class="bg-green-500 text-white px-4 py-2 rounded mb-4 inline-block hover:bg-green-600">+ Add New Product</a>

<table class="table-auto w-full border">
    <thead>
        <tr>
            <th class="border px-4 py-2">ID</th>
            <th class="border px-4 py-2">Name</th>
            <th class="border px-4 py-2">Price</th>
            <th class="border px-4 py-2">Stock</th>
            <th class="border px-4 py-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $product)
        <tr>
            <td class="border px-4 py-2">{{ $product->id }}</td>
            <td class="border px-4 py-2">{{ $product->name }}</td>
            <td class="border px-4 py-2">${{ number_format($product->price, 2) }}</td>
            <td class="border px-4 py-2">{{ $product->stock }}</td>
            <td class="border px-4 py-2 flex gap-2">
                <a href="{{ route('admin.products.edit', $product) }}" class="bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600">Edit</a>
                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete this product?');">
                    @csrf
                    @method('DELETE')
                    <button class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
