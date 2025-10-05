<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <!-- Navigation -->
    <nav class="bg-white shadow">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('products.index') }}" class="text-2xl font-bold text-blue-600">Mini Shop</a>

            <div class="flex items-center space-x-4">
                @auth
                    <span class="mr-4">Hi, {{ auth()->user()->name }}</span>

                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('products.index') }}" class="text-blue-500 hover:text-blue-700">
                            Manage Products
                        </a>
                    @endif

                    <!-- Cart link with badge for customers -->
                    @if(auth()->user()->role === 'customer')
                        @php
                            $cart = session('cart', []);
                            $cartCount = array_sum(array_column($cart, 'quantity'));
                        @endphp
                        <a href="{{ route('cart.view') }}" class="relative text-blue-500 hover:text-blue-700">
                            🛒 Cart
                            @if($cartCount > 0)
                                <span class="absolute -top-2 -right-3 bg-red-500 text-white text-xs px-2 py-1 rounded-full">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>
                    @endif

                    <!-- Logout form (POST) -->
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-red-500 hover:text-red-700 underline">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-blue-500 hover:text-blue-700">Login</a>
                    <a href="{{ route('register') }}" class="text-blue-500 hover:text-blue-700">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-6">

        <!-- Flash messages -->
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded shadow">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>
