@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Your Cart</h1>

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

@if(empty($cart))
    <p>Your cart is empty.</p>
@else
    <!-- Checkout Form -->
    <form action="{{ route('checkout') }}" method="POST">
        @csrf
        <table class="w-full border mb-4 text-center">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border p-2 text-left">Product</th>
                    <th class="border p-2">Price</th>
                    <th class="border p-2">Quantity</th>
                    <th class="border p-2">Subtotal</th>
                    <th class="border p-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach($cart as $id => $item)
                    @php 
                        $subtotal = $item['price'] * $item['quantity']; 
                        $total += $subtotal; 
                    @endphp
                    <tr>
                        <td class="border p-2 flex items-center gap-2">
                            @if(isset($item['image']))
                                <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="w-16 h-16 object-cover rounded">
                            @endif
                            <span>{{ $item['name'] }}</span>
                        </td>
                        <td class="border p-2">${{ number_format($item['price'], 2) }}</td>
                        <td class="border p-2">
                            <form action="{{ route('cart.update', $id) }}" method="POST" class="flex gap-2 justify-center items-center">
                                @csrf
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="border p-1 w-20 rounded">
                                <button type="submit" class="bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600">Update</button>
                            </form>
                        </td>
                        <td class="border p-2">${{ number_format($subtotal, 2) }}</td>
                        <td class="border p-2">
                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p class="text-xl font-bold mb-4">Total: ${{ number_format($total, 2) }}</p>
        <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded hover:bg-green-600">Checkout</button>
    </form>
@endif
@endsection
