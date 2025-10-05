<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // Show catalog page
    public function catalog()
    {
        $products = Product::all();
        return view('customer.catalog', compact('products'));
    }

    // Add product to cart (stored in session) using product ID
    public function addToCart(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $quantity = (int) $request->input('quantity', 1);
        if ($quantity < 1) $quantity = 1;

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $quantity;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'image' => $product->image
            ];
        }

        session(['cart' => $cart]);

        return redirect()->route('cart.view')->with('success', "{$product->name} added to cart!");
    }

    // View cart
    public function viewCart()
    {
        $cart = session()->get('cart', []);
        return view('customer.cart', compact('cart'));
    }

    // Update quantity in cart using product ID
    public function updateCart(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $quantity = (int) $request->input('quantity', 1);
        if ($quantity < 1) $quantity = 1;

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] = $quantity;
            session(['cart' => $cart]);
        }

        return redirect()->route('cart.view')->with('success', 'Cart updated.');
    }

    // Remove product from cart using product ID
    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session(['cart' => $cart]);
        }

        return redirect()->route('cart.view')->with('success', 'Item removed from cart.');
    }

    // Checkout
    public function checkout()
{
    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return redirect()->route('cart.view')->with('error', 'Cart is empty!');
    }

    $total = 0;

    // Create a new order
    $order = Order::create([
        'user_id' => auth()->id(),
        'total' => 0
    ]);

    foreach ($cart as $productId => $details) {
        $product = Product::find($productId);

        if (!$product || $product->stock < $details['quantity']) {
            return redirect()->route('cart.view')->with('error', "Not enough stock for {$details['name']}.");
        }

        // Calculate line total
        $lineTotal = $product->price * $details['quantity'];

        // Create order item with required fields
        $order->items()->create([
            'product_id' => $productId,
            'qty' => $details['quantity'],
            'unit_price' => $product->price,
            'line_total' => $lineTotal
        ]);

        // Decrement product stock
        $product->decrement('stock', $details['quantity']);

        // Add to order total
        $total += $lineTotal;
    }

    // Update order total
    $order->update(['total' => $total]);

    // Clear cart
    session()->forget('cart');

    return redirect()->route('orders.show', $order)->with('success', 'Order placed successfully!');
}

}
