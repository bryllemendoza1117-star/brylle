<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Checkout') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Order Summary -->
                <div class="md:col-span-2 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-4">Order Summary</h3>
                    
                    <div class="space-y-4 mb-6">
                        @foreach($cartItems as $item)
                            <div class="flex justify-between items-center border-b border-gray-200 dark:border-gray-700 pb-4">
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-gray-100">{{ $item->product->title }}</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Qty: {{ $item->quantity }}</p>
                                </div>
                                <span class="text-gray-900 dark:text-gray-100">₱{{ number_format($item->product->price * $item->quantity, 2) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf
                        
                        <!-- Select Address -->
                        <div class="mb-6">
                            <label for="address_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Delivery Address</label>
                            <select name="address_id" id="address_id" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" required>
                                <option value="">Select an address</option>
                                @foreach($addresses as $address)
                                    <option value="{{ $address->id }}" @selected($address->is_default)>
                                        {{ $address->full_name }} - {{ $address->street_address }}, {{ $address->city }}
                                        @if($address->is_default) (Default) @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('address_id')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        @if($addresses->isEmpty())
                            <div class="bg-yellow-50 dark:bg-yellow-900 border border-yellow-200 dark:border-yellow-700 rounded p-4 mb-6">
                                <p class="text-yellow-800 dark:text-yellow-200">
                                    You don't have any saved addresses. 
                                    <a href="{{ route('addresses.create') }}" class="font-semibold hover:underline">Add a new address</a>
                                </p>
                            </div>
                        @endif

                        <button type="submit" class="w-full bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
                            Place Order
                        </button>
                    </form>
                </div>

                <!-- Total -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 h-fit">
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-4">Total Amount</h3>
                    
                    <div class="space-y-2 mb-6 pb-6 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex justify-between text-gray-600 dark:text-gray-400">
                            <span>Subtotal:</span>
                            <span>₱{{ number_format($total, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600 dark:text-gray-400">
                            <span>Shipping:</span>
                            <span>Free</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center">
                        <span class="text-xl font-semibold text-gray-900 dark:text-gray-100">Total:</span>
                        <span class="text-2xl font-bold text-gray-900 dark:text-gray-100">₱{{ number_format($total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
