<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Approve Products') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if($products->count())
                <div class="space-y-4">
                    @foreach($products as $product)
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                            <div class="grid grid-cols-4 gap-6 items-start">
                                <!-- Image -->
                                <div>
                                    @if($product->primaryImage())
                                        <img src="{{ asset('storage/' . $product->primaryImage()->image_path) }}" alt="{{ $product->title }}" class="w-full h-40 object-cover rounded">
                                    @else
                                        <div class="w-full h-40 bg-gray-200 dark:bg-gray-700 rounded flex items-center justify-center">
                                            <span class="text-gray-500">No Image</span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Details -->
                                <div class="col-span-2">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">{{ $product->title }}</h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">{{ Str::limit($product->description, 100) }}</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                                        <strong>Seller:</strong> {{ $product->user->name }}
                                    </p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                                        <strong>Category:</strong> {{ ucfirst($product->category) }}
                                    </p>
                                    <p class="text-lg font-bold text-gray-900 dark:text-gray-100">
                                        ₱{{ number_format($product->price, 2) }} (Stock: {{ $product->stock }})
                                    </p>
                                </div>

                                <!-- Actions -->
                                <div class="space-y-2">
                                    <form action="{{ route('admin.products.approve', $product) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition text-sm font-semibold">
                                            ✓ Approve
                                        </button>
                                    </form>

                                    <button type="button" onclick="document.getElementById('reject-form-{{ $product->id }}').style.display = 'block'" class="w-full bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition text-sm font-semibold">
                                        ✕ Reject
                                    </button>

                                    <!-- Reject Form (Hidden) -->
                                    <div id="reject-form-{{ $product->id }}" style="display: none;" class="mt-4 p-4 bg-red-50 dark:bg-red-900 rounded">
                                        <form action="{{ route('admin.products.reject', $product) }}" method="POST">
                                            @csrf
                                            <textarea name="rejection_reason" placeholder="Reason for rejection..." class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm text-sm" rows="3" required></textarea>
                                            <button type="submit" class="mt-2 w-full bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition text-sm">Submit</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $products->links() }}
                </div>
            @else
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-12 text-center">
                    <p class="text-gray-600 dark:text-gray-400 text-lg">No products pending approval</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
