<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function orders()
    {
        // Check if the user is admin
        if (!auth()->user() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        // Get all orders with user and order items
        $orders = Order::with('user', 'orderItems.product')->latest()->get();

        return view('admin.orders', compact('orders'));
    }
}
