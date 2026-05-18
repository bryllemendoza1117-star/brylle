<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Shopping Cart') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if($cartItems->count())
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <table class="w-full">
                            <thead class="border-b border-gray-200 dark:border-gray-700">
                                <tr>
                                    <th class="text-left py-3 text-gray-900 dark:text-gray-100">Product</th>
                                    <th class="text-left py-3 text-gray-900 dark:text-gray-100">Price</th>
                                    <th class="text-left py-3 text-gray-900 dark:text-gray-100">Quantity</th>
                                    <th class="text-left py-3 text-gray-900 dark:text-gray-100">Subtotal</th>
                                    <th class="text-left py-3 text-gray-900 dark:text-gray-100">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cartItems as $item)
                                    <tr class="border-b border-gray-200 dark:border-gray-700">
                                        <td class="py-4">
                                            <div class="flex items-center gap-4">
                                                @if($item->product->primaryImage())
                                                    <img src="{{ asset('storage/' . $item->product->primaryImage()->image_path) }}" alt="{{ $item->product->title }}" class="w-16 h-16 object-cover rounded">
                                                @endif
                                                <div>
                                                    <a href="{{ route('shop.show', $item->product) }}" class="text-blue-600 hover:text-blue-800 font-semibold">{{ $item->product->title }}</a>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 text-gray-900 dark:text-gray-100">₱{{ number_format($item->product->price, 2) }}</td>
                                        <td class="py-4">
                                            <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" class="w-16 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                                <button type="submit" class="text-blue-600 hover:text-blue-800 text-sm">Update</button>
                                            </form>
                                        </td>
                                        <td class="py-4 text-gray-900 dark:text-gray-100 font-semibold">₱{{ number_format($item->product->price * $item->quantity, 2) }}</td>
                                        <td class="py-4">
                                            <form action="{{ route('cart.remove', $item) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm" onclick="return confirm('Remove from cart?')">Remove</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Total</h3>
                        <span class="text-3xl font-bold text-gray-900 dark:text-gray-100">₱{{ number_format($total, 2) }}</span>
                    </div>
                    <div class="flex gap-4">
                        <a href="{{ route('shop.index') }}" class="flex-1 bg-gray-600 text-white px-4 py-3 rounded text-center hover:bg-gray-700 transition">
                            Continue Shopping
                        </a>
                        <a href="{{ route('checkout') }}" class="flex-1 bg-blue-600 text-white px-4 py-3 rounded text-center hover:bg-blue-700 transition font-semibold">
                            Proceed to Checkout
                        </a>
                    </div>
                </div>
            @else
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-12 text-center">
                    <p class="text-gray-600 dark:text-gray-400 text-lg mb-4">Your cart is empty</p>
                    <a href="{{ route('shop.index') }}" class="inline-block bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700 transition">
                        Continue Shopping
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
