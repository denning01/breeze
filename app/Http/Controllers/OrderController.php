<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // Web checkout method
    public function checkout(Request $request)
    {
        $cart = $request->input('cart'); // array: product_id => qty
        $user = auth()->user();

        DB::beginTransaction();

        try {
            $total = 0;

            foreach ($cart as $product_id => $qty) {
                $product = Product::findOrFail($product_id);

                if ($product->stock < $qty) {
                    return back()->with('error', "Insufficient stock for {$product->name}");
                }

                $total += $product->price * $qty;
            }

            $order = Order::create([
                'user_id' => $user->id,
                'total' => $total
            ]);

            foreach ($cart as $product_id => $qty) {
                $product = Product::findOrFail($product_id);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'qty' => $qty,
                    'unit_price' => $product->price,
                    'line_total' => $product->price * $qty,
                ]);

                // Reduce stock
                $product->decrement('stock', $qty);
            }

            DB::commit();

            return redirect()->route('orders.show', $order->id)
                             ->with('success', 'Order placed successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    // Web show order
    public function show(Order $order)
{
    // Load the correct relationship
    $order->load('items.product'); // <-- use "items" instead of "orderItems"

    return view('orders.show', compact('order'));
}

    // --- New API method ---
    public function apiStore(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        $user = $request->user();
        $cart = collect($request->items);

        DB::beginTransaction();

        try {
            $total = 0;

            // Validate stock & calculate total
            foreach ($cart as $item) {
                $product = Product::findOrFail($item['product_id']);
                if ($product->stock < $item['qty']) {
                    return response()->json([
                        'success' => false,
                        'message' => "Insufficient stock for {$product->name}"
                    ], 400);
                }
                $total += $product->price * $item['qty'];
            }

            // Create order
            $order = Order::create([
                'user_id' => $user->id,
                'total' => $total,
            ]);

            // Create order items & reduce stock
            foreach ($cart as $item) {
                $product = Product::findOrFail($item['product_id']);
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'qty' => $item['qty'],
                    'unit_price' => $product->price,
                    'line_total' => $product->price * $item['qty'],
                ]);
                $product->decrement('stock', $item['qty']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully!',
                'order_id' => $order->id,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong: ' . $e->getMessage()
            ], 500);
        }
    }
}
