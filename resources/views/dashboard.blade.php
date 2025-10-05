<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Welcome Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>

            <!-- Admin Links Section -->
            @if(auth()->user()->role === 'admin')
            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                <!-- Products Management -->
                <div class="p-6 bg-white rounded shadow">
                    <h2 class="text-xl font-semibold mb-4">Products</h2>
                    <a href="{{ route('admin.products.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                        Add New Product
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="ml-2 bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                        Manage Products
                    </a>
                </div>

                <!-- Orders Management -->
                <div class="p-6 bg-white rounded shadow">
                    <h2 class="text-xl font-semibold mb-4">Orders</h2>
                    <a href="{{ route('admin.orders') }}" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                        View All Orders
                    </a>
                </div>

                <!-- Other Admin Tools -->
                <div class="p-6 bg-white rounded shadow">
                    <h2 class="text-xl font-semibold mb-4">Other Tools</h2>
                    <p>Manage users, reports, or settings here.</p>
                </div>

            </div>
            @else
            <!-- Regular user greeting -->
            <div class="mt-6 p-6 bg-white rounded shadow">
                <p>Welcome! Browse our <a href="{{ route('catalog.index') }}" class="text-blue-500 underline">catalog</a> to see products.</p>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
