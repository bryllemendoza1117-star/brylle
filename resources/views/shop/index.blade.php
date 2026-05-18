<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Shop') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6 flex justify-between items-center">
                <div>
                    <a href="{{ route('shop.index') }}" class="text-blue-600 hover:text-blue-800">All</a>
                    <a href="{{ route('shop.index', ['category' => 'furniture']) }}" class="ml-4 text-blue-600 hover:text-blue-800">Furniture</a>
                    <a href="{{ route('shop.index', ['category' => 'toys']) }}" class="ml-4 text-blue-600 hover:text-blue-800">Toys</a>
                </div>
                <a href="{{ route('cart.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Cart ({{ auth()->user()?->carts()->count() ?? 0 }})
                </a>
            </div>

            @if($products->count())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($products as $product)
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-lg transition">
                            @if($product->primaryImage())
                                <img src="{{ asset('storage/' . $product->primaryImage()->image_path) }}" alt="{{ $product->title }}" class="w-full h-48 object-cover rounded-t-lg">
                            @else
                                <div class="w-full h-48 bg-gray-200 dark:bg-gray-700 rounded-t-lg flex items-center justify-center">
                                    <span class="text-gray-500">No Image</span>
                                </div>
                            @endif
                            <div class="p-4">
                                <h3 class="font-semibold text-gray-900 dark:text-gray-100 truncate">{{ $product->title }}</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">{{ Str::limit($product->description, 60) }}</p>
                                <div class="flex justify-between items-center mb-3">
                                    <span class="text-lg font-bold text-gray-900 dark:text-gray-100">₱{{ number_format($product->price, 2) }}</span>
                                    <span class="text-xs bg-gray-200 dark:bg-gray-700 px-2 py-1 rounded">{{ ucfirst($product->category) }}</span>
                                </div>
                                <a href="{{ route('shop.show', $product) }}" class="w-full bg-blue-600 text-white px-4 py-2 rounded text-center hover:bg-blue-700 transition">
                                    View Details
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $products->links() }}
                </div>
            @else
                <div class="bg-white dark:bg-gray-800 rounded-lg p-8 text-center">
                    <p class="text-gray-600 dark:text-gray-400">No products available</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
