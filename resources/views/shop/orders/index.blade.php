<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('My Orders') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if($orders->count())
                <div class="space-y-4">
                    @foreach($orders as $order)
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Order ID: <span class="font-mono">{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</span></p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $order->created_at->format('M d, Y \a\t g:i A') }}</p>
                                </div>
                                <span class="px-4 py-2 rounded text-white text-sm font-semibold
                                    @if($order->status === 'pending') bg-yellow-500
                                    @elseif($order->status === 'approved') bg-blue-500
                                    @elseif($order->status === 'shipped') bg-purple-500
                                    @elseif($order->status === 'delivered') bg-green-500
                                    @else bg-red-500
                                    @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>

                            <div class="mb-4 pb-4 border-b border-gray-200 dark:border-gray-700">
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">Items:</p>
                                @foreach($order->items as $item)
                                    <p class="text-sm text-gray-900 dark:text-gray-100">
                                        {{ $item->product->title }} x {{ $item->quantity }} - ₱{{ number_format($item->price * $item->quantity, 2) }}
                                    </p>
                                @endforeach
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                    Total: ₱{{ number_format($order->total_amount, 2) }}
                                </span>
                                <a href="{{ route('orders.show', $order) }}" class="text-blue-600 hover:text-blue-800">View Details →</a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $orders->links() }}
                </div>
            @else
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-12 text-center">
                    <p class="text-gray-600 dark:text-gray-400 text-lg mb-4">You don't have any orders yet</p>
                    <a href="{{ route('shop.index') }}" class="inline-block bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700 transition">
                        Start Shopping
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
