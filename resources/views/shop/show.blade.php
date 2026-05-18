<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $product->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Images -->
                    <div>
                        @if($product->images->count())
                            <div class="mb-4" id="mainImage">
                                <img src="{{ asset('storage/' . $product->primaryImage()->image_path) }}" alt="{{ $product->title }}" class="w-full h-96 object-cover rounded-lg">
                            </div>
                            @if($product->images->count() > 1)
                                <div class="grid grid-cols-4 gap-2">
                                    @foreach($product->images as $image)
                                        <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $product->title }}" class="w-full h-20 object-cover rounded cursor-pointer hover:opacity-80" onclick="document.getElementById('mainImage').innerHTML = '<img src=\'{{ asset('storage/' . $image->image_path) }}\' alt=\'{{ $product->title }}\' class=\'w-full h-96 object-cover rounded-lg\'>'">
                                    @endforeach
                                </div>
                            @endif
                        @else
                            <div class="w-full h-96 bg-gray-200 dark:bg-gray-700 rounded-lg flex items-center justify-center">
                                <span class="text-gray-500">No Image Available</span>
                            </div>
                        @endif
                    </div>

                    <!-- Details -->
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-4">{{ $product->title }}</h1>
                        
                        <div class="mb-4">
                            <span class="text-4xl font-bold text-gray-900 dark:text-gray-100">₱{{ number_format($product->price, 2) }}</span>
                        </div>

                        <div class="mb-4">
                            <span class="inline-block bg-{{ $product->stock > 0 ? 'green' : 'red' }}-100 text-{{ $product->stock > 0 ? 'green' : 'red' }}-800 px-4 py-2 rounded">
                                {{ $product->stock > 0 ? 'In Stock (' . $product->stock . ')' : 'Out of Stock' }}
                            </span>
                        </div>

                        <div class="mb-6">
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">Description</h3>
                            <p class="text-gray-600 dark:text-gray-400">{{ $product->description }}</p>
                        </div>

                        @if($product->stock > 0)
                            <form action="{{ route('cart.add', $product) }}" method="POST" class="space-y-4">
                                @csrf
                                <div>
                                    <label for="quantity" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Quantity</label>
                                    <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    @error('quantity')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                <button type="submit" class="w-full bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition text-lg font-semibold">
                                    Add to Cart
                                </button>
                            </form>
                        @endif

                        <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                <strong>Seller:</strong> {{ $product->user->name }}
                            </p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                <strong>Category:</strong> {{ ucfirst($product->category) }}
                            </p>
                        </div>

                        <div class="mt-6">
                            <a href="{{ route('shop.index') }}" class="text-blue-600 hover:text-blue-800">← Back to Shop</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
