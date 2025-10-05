@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Order Summary</h1>

<div class="bg-white p-6 rounded shadow">
    <p class="mb-4">Order ID: <span class="font-semibold">{{ $order->id }}</span></p>
    <p class="mb-4">Placed by: <span class="font-semibold">{{ $order->user->name }}</span></p>
    <p class="mb-4">Total: <span class="font-semibold">${{ number_format($order->total, 2) }}</span></p>

    <h2 class="text-2xl font-bold mb-4">Items:</h2>

    <div class="overflow-x-auto">
        <table class="w-full text-left border border-gray-200">
            <thead>
                <tr class="bg-gray-100">
                    <th class="px-4 py-2 border-b">Product</th>
                    <th class="px-4 py-2 border-b">Qty</th>
                    <th class="px-4 py-2 border-b">Unit Price</th>
                    <th class="px-4 py-2 border-b">Line Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)

                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 border-b">{{ $item->product->name }}</td>
                    <td class="px-4 py-2 border-b">{{ $item->qty }}</td>
                    <td class="px-4 py-2 border-b">${{ number_format($item->unit_price, 2) }}</td>
                    <td class="px-4 py-2 border-b">${{ number_format($item->line_total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        <a href="{{ route('products.index') }}" class="bg-blue-500 text-white px-6 py-3 rounded hover:bg-blue-600">Back to Shop</a>
    </div>
</div>
@endsection
