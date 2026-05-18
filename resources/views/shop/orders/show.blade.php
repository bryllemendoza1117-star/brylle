<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Order #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="grid grid-cols-2 gap-6 mb-6 pb-6 border-b border-gray-200 dark:border-gray-700">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Order Information</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                            <strong>Order ID:</strong> {{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                            <strong>Date:</strong> {{ $order->created_at->format('M d, Y \a\t g:i A') }}
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            <strong>Status:</strong> 
                            <span class="px-2 py-1 rounded text-white text-xs font-semibold
                                @if($order->status === 'pending') bg-yellow-500
                                @elseif($order->status === 'approved') bg-blue-500
                                @elseif($order->status === 'shipped') bg-purple-500
                                @elseif($order->status === 'delivered') bg-green-500
                                @else bg-red-500
                                @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </p>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Delivery Address</h3>
                        <p class="text-sm text-gray-900 dark:text-gray-100">{{ $order->address->full_name }}</p>
                        <p class="text-sm text-gray-900 dark:text-gray-100">{{ $order->address->street_address }}</p>
                        <p class="text-sm text-gray-900 dark:text-gray-100">{{ $order->address->barangay }}, {{ $order->address->city }}</p>
                        <p class="text-sm text-gray-900 dark:text-gray-100">{{ $order->address->province }} {{ $order->address->postal_code }}</p>
                        <p class="text-sm text-gray-900 dark:text-gray-100 mt-2">📱 {{ $order->address->phone_number }}</p>
                    </div>
                </div>

                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Order Items</h3>
                <div class="space-y-4 mb-6 pb-6 border-b border-gray-200 dark:border-gray-700">
                    @foreach($order->items as $item)
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="font-semibold text-gray-900 dark:text-gray-100">{{ $item->product->title }}</p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">₱{{ number_format($item->price, 2) }} × {{ $item->quantity }}</p>
                            </div>
                            <span class="font-semibold text-gray-900 dark:text-gray-100">₱{{ number_format($item->price * $item->quantity, 2) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="flex justify-between items-center mb-6">
                    <span class="text-xl font-semibold text-gray-900 dark:text-gray-100">Total Amount</span>
                    <span class="text-2xl font-bold text-gray-900 dark:text-gray-100">₱{{ number_format($order->total_amount, 2) }}</span>
                </div>

                @if($order->status === 'rejected')
                    <div class="bg-red-50 dark:bg-red-900 border border-red-200 dark:border-red-700 rounded p-4">
                        <p class="text-red-800 dark:text-red-200 text-sm"><strong>Rejection Reason:</strong></p>
                        <p class="text-red-800 dark:text-red-200 text-sm">{{ $order->rejection_reason }}</p>
                    </div>
                @endif
            </div>

            <a href="{{ route('orders.index') }}" class="text-blue-600 hover:text-blue-800">← Back to Orders</a>
        </div>
    </div>
</x-app-layout>
