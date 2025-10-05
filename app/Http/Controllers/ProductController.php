<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // ----------------------
    // Public Methods
    // ----------------------
    public function index() // Public product listing
    {
        $products = Product::all();

        // If admin, redirect to admin view
        if (auth()->check() && auth()->user()->role === 'admin') {
            return view('admin.products.index', compact('products'));
        }

        return view('products.index', compact('products'));
    }

    public function show(Product $product) // Single product view
    {
        return view('products.show', compact('product'));
    }

    // ----------------------
    // Admin Methods
    // ----------------------
    public function create()
    {
        $this->authorizeAdmin();
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $data = $this->validateData($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request);
        }

        Product::create($data);

        return redirect()->route('admin.products.index')
                         ->with('success', 'Product created successfully!');
    }

    public function edit(Product $product)
    {
        $this->authorizeAdmin();
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $this->authorizeAdmin();

        $data = $this->validateData($request);

        if ($request->hasFile('image')) {
            $this->deleteImage($product);
            $data['image'] = $this->storeImage($request);
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
                         ->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        $this->authorizeAdmin();

        $this->deleteImage($product);
        $product->delete();

        return redirect()->route('admin.products.index')
                         ->with('success', 'Product deleted successfully!');
    }

    // ----------------------
    // API Methods
    // ----------------------
    public function apiIndex()
    {
        $products = Product::all();
        return response()->json(['success' => true, 'data' => $products]);
    }

    // ----------------------
    // Private Helpers
    // ----------------------
    private function authorizeAdmin()
    {
        if (!auth()->user() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }
    }

    private function validateData(Request $request)
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048'
        ]);
    }

    private function storeImage(Request $request)
    {
        return $request->file('image')->store('products', 'public');
    }

    private function deleteImage(Product $product)
    {
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            try {
                Storage::disk('public')->delete($product->image);
            } catch (\Exception $e) {
                \Log::error("Failed to delete product image: {$e->getMessage()}");
            }
        }
    }
}
