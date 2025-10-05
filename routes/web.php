<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// ----------------------
// Public Routes
// ----------------------

// Homepage -> redirect logged-in users to catalog, guests see product index
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('catalog.index');
    }
    return app(ProductController::class)->index();
})->name('products.index');

// ----------------------
// Authenticated Users
// ----------------------
Route::middleware(['auth', 'verified'])->group(function () {

    // Redirect /dashboard to catalog
    Route::get('/dashboard', function () {
        return redirect()->route('catalog.index');
    })->name('dashboard');

    // Profile management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ----------------------
    // Admin Product Management
    // ----------------------
    Route::prefix('admin')->name('admin.')->group(function () {

        // List all products (admin)
        Route::get('/products', [ProductController::class, 'index'])->name('products.index');

        // Create new product
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');

        // Edit/update/delete product
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

        // Admin Orders
        Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    });

    // Product detail page (show) — must come after admin CRUD routes
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

    // ----------------------
    // Customer Catalog, Cart & Checkout
    // ----------------------
    Route::get('/catalog', [CustomerController::class, 'catalog'])->name('catalog.index');

    Route::post('/cart/add/{id}', [CustomerController::class, 'addToCart'])->name('cart.add');
    Route::get('/cart', [CustomerController::class, 'viewCart'])->name('cart.view');
    Route::post('/cart/update/{id}', [CustomerController::class, 'updateCart'])->name('cart.update');
    Route::post('/cart/remove/{id}', [CustomerController::class, 'removeFromCart'])->name('cart.remove');

    Route::post('/checkout', [CustomerController::class, 'checkout'])->name('checkout');

    // Customer Orders (view own orders)
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
});

require __DIR__.'/auth.php';
