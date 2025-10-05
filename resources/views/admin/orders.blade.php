@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-4">All Orders</h1>

<table class="border w-full">
    <thead>
        <tr>
            <th class="border px-2 py-1">Order ID</th>
            <th class="border px-2 py-1">Customer</th>
            <th class="border px-2 py-1">Items</th>
            <th class="border px-2 py-1">Total ($)</th>
            <th class="border px-2 py-1">Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $order)
        <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->user->name }} ({{ $order->user->email }})</td>
            <td>
                <ul>
                    @foreach($order->orderItems as $item)
                        <li>{{ $item->product->name }} x {{ $item->qty }} = ${{ $item->line_total }}</li>
                    @endforeach
                </ul>
            </td>
            <td>${{ $order->total }}</td>
            <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
