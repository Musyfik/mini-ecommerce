<x-app-layout>
    <x-slot name="header">
        <h2 class="font-light text-2xl text-gray-800 dark:text-gray-100 tracking-tight">
            {{ __('My Orders') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 sm:rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="p-8 lg:p-12">
                    @if(session('success'))
                        <div class="mb-8 p-4 text-sm text-green-800 rounded-2xl bg-green-50 dark:bg-gray-800 dark:text-green-400 border border-green-200 dark:border-green-800" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($orders->isEmpty())
                        <div class="text-center py-16">
                            <svg class="mx-auto h-16 w-16 text-gray-300 dark:text-gray-600 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                            <p class="text-lg text-gray-500 dark:text-gray-400 mb-6 font-light">You haven't placed any orders yet.</p>
                            <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center px-8 py-3 bg-gray-900 dark:bg-white text-white dark:text-gray-900 rounded-full font-medium hover:bg-gray-800 dark:hover:bg-gray-100 transition focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 dark:focus:ring-offset-gray-800">
                                Start Shopping
                            </a>
                        </div>
                    @else
                        <div class="space-y-12">
                            @foreach($orders as $order)
                                <div class="bg-gray-50 dark:bg-gray-900/50 rounded-3xl p-6 lg:p-8 border border-gray-100 dark:border-gray-700">
                                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 pb-6 border-b border-gray-200 dark:border-gray-700 gap-4">
                                        <div>
                                            <p class="text-xs tracking-widest text-gray-500 dark:text-gray-400 font-semibold uppercase mb-1">Order #{{ $order->id }}</p>
                                            <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $order->created_at->format('F d, Y') }}</p>
                                        </div>
                                        <div class="flex items-center gap-6">
                                            <div class="text-right">
                                                <p class="text-xs tracking-widest text-gray-500 dark:text-gray-400 font-semibold uppercase mb-1">Total</p>
                                                <p class="text-lg font-medium text-gray-900 dark:text-gray-100">${{ number_format($order->total_price, 2) }}</p>
                                            </div>
                                            <div>
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700 ring-1 ring-inset ring-green-600/20 dark:bg-green-500/10 dark:text-green-400 dark:ring-green-500/20 capitalize">
                                                    {{ $order->status }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="space-y-6">
                                        @foreach($order->items as $item)
                                            <div class="flex items-center gap-6">
                                                <div class="shrink-0 w-16 h-16 sm:w-20 sm:h-20 rounded-xl overflow-hidden bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700">
                                                    <img src="{{ $item->product->image ?? 'https://via.placeholder.com/100x100.png?text=No+Image' }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                                </div>
                                                <div class="flex-1 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                                    <div>
                                                        <a href="{{ route('products.show', $item->product->slug) }}" class="text-base font-medium text-gray-900 dark:text-white hover:underline">{{ $item->product->name }}</a>
                                                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Qty: {{ $item->quantity }} <span class="mx-2">&times;</span> ${{ number_format($item->price, 2) }}</p>
                                                    </div>
                                                    <div class="text-base font-medium text-gray-900 dark:text-white">
                                                        ${{ number_format($item->quantity * $item->price, 2) }}
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
