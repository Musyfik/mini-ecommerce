<x-app-layout>
    <x-slot name="header">
        <h2 class="font-light text-2xl text-gray-800 dark:text-gray-100 tracking-tight">
            {{ __('Shopping Cart') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 sm:rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="p-8 lg:p-12">
                    @if(session('success'))
                        <div class="mb-8 p-4 text-sm text-green-800 rounded-2xl bg-green-50 dark:bg-gray-800 dark:text-green-400 border border-green-200 dark:border-green-800" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="mb-8 p-4 text-sm text-red-800 rounded-2xl bg-red-50 dark:bg-gray-800 dark:text-red-400 border border-red-200 dark:border-red-800" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    @if($cartItems->isEmpty())
                        <div class="text-center py-16">
                            <svg class="mx-auto h-16 w-16 text-gray-300 dark:text-gray-600 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <p class="text-lg text-gray-500 dark:text-gray-400 mb-6 font-light">Your cart feels a bit empty.</p>
                            <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center px-8 py-3 bg-gray-900 dark:bg-white text-white dark:text-gray-900 rounded-full font-medium hover:bg-gray-800 dark:hover:bg-gray-100 transition focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 dark:focus:ring-offset-gray-800">
                                Browse Products
                            </a>
                        </div>
                    @else
                        <div class="space-y-8">
                            @foreach($cartItems as $item)
                                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 pb-8 border-b border-gray-100 dark:border-gray-700 last:border-0 last:pb-0">
                                    <div class="shrink-0 w-24 h-24 sm:w-32 sm:h-32 rounded-2xl overflow-hidden bg-gray-100 dark:bg-gray-900">
                                        <img src="{{ $item->product->image ?? 'https://via.placeholder.com/200x200.png?text=No+Image' }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                    </div>
                                    <div class="flex-1 flex flex-col justify-between self-stretch py-1">
                                        <div>
                                            <div class="flex justify-between items-start">
                                                <div>
                                                    <div class="text-[10px] uppercase tracking-widest text-gray-500 dark:text-gray-400 font-semibold mb-1">{{ $item->product->category->name }}</div>
                                                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                                        <a href="{{ route('products.show', $item->product->slug) }}" class="hover:underline">{{ $item->product->name }}</a>
                                                    </h3>
                                                </div>
                                                <p class="text-lg font-medium text-gray-900 dark:text-gray-100">${{ number_format($item->product->price * $item->quantity, 2) }}</p>
                                            </div>
                                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">${{ number_format($item->product->price, 2) }} each</p>
                                        </div>
                                        <div class="flex items-center justify-between mt-4">
                                            <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center border border-gray-200 dark:border-gray-700 rounded-full overflow-hidden">
                                                @csrf
                                                @method('PATCH')
                                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" class="w-16 text-center border-none bg-transparent py-1.5 text-sm focus:ring-0 text-gray-900 dark:text-gray-100" onchange="this.form.submit()">
                                            </form>
                                            <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-sm font-medium text-red-500 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300 transition">Remove</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="mt-12 bg-gray-50 dark:bg-gray-900/50 rounded-3xl p-8 border border-gray-100 dark:border-gray-700">
                            <div class="flex items-center justify-between text-base font-medium text-gray-900 dark:text-gray-100 mb-6">
                                <p>Subtotal</p>
                                <p class="text-2xl">${{ number_format($total, 2) }}</p>
                            </div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-8 font-light">Shipping and taxes calculated at checkout.</p>
                            <form action="{{ route('checkout.store') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full flex items-center justify-center px-8 py-4 bg-gray-900 dark:bg-white text-white dark:text-gray-900 rounded-full font-medium tracking-wide hover:bg-gray-800 dark:hover:bg-gray-100 transition focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 dark:focus:ring-offset-gray-800">
                                    Proceed to Checkout
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
