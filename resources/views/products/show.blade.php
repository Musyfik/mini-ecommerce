<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
            <a href="{{ route('products.index') }}" class="hover:text-gray-900 dark:hover:text-gray-100 transition">Products</a>
            <span>/</span>
            <span>{{ $product->category->name }}</span>
            <span>/</span>
            <span class="text-gray-900 dark:text-gray-100">{{ $product->name }}</span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 sm:rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="md:flex">
                    <div class="md:w-5/12 lg:w-1/2 bg-gray-50 dark:bg-gray-900 flex items-center justify-center p-8">
                        <img src="{{ $product->image ?? 'https://via.placeholder.com/600x600.png?text=No+Image' }}" alt="{{ $product->name }}" class="w-full max-w-md rounded-2xl shadow-lg object-cover aspect-square">
                    </div>
                    <div class="md:w-7/12 lg:w-1/2 p-10 lg:p-16 flex flex-col justify-center">
                        <div class="text-xs tracking-widest text-gray-500 dark:text-gray-400 font-semibold uppercase mb-3">{{ $product->category->name }}</div>
                        <h1 class="text-3xl lg:text-4xl font-light text-gray-900 dark:text-gray-100 mb-4 leading-tight">{{ $product->name }}</h1>
                        <p class="text-3xl font-medium text-gray-900 dark:text-gray-100 mb-6">${{ number_format($product->price, 2) }}</p>
                        
                        <div class="mb-8 text-gray-600 dark:text-gray-400 leading-relaxed font-light">
                            {{ $product->description }}
                        </div>

                        <div class="mb-8 flex items-center gap-3">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Availability:</span>
                            @if($product->stock > 0)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700 ring-1 ring-inset ring-green-600/20 dark:bg-green-500/10 dark:text-green-400 dark:ring-green-500/20">
                                    In Stock ({{ $product->stock }})
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-50 text-red-700 ring-1 ring-inset ring-red-600/10 dark:bg-red-400/10 dark:text-red-400 dark:ring-red-400/20">
                                    Out of Stock
                                </span>
                            @endif
                        </div>

                        <form action="{{ route('cart.store') }}" method="POST" class="mt-auto pt-8 border-t border-gray-100 dark:border-gray-700">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="flex items-center gap-6">
                                <div class="flex items-center border border-gray-300 dark:border-gray-600 rounded-full bg-white dark:bg-gray-800 overflow-hidden">
                                    <label for="quantity" class="sr-only">Quantity</label>
                                    <input type="number" id="quantity" name="quantity" min="1" max="{{ $product->stock }}" value="1" class="w-20 text-center border-none focus:ring-0 text-gray-900 dark:text-gray-100 bg-transparent py-3">
                                </div>
                                <button type="submit" @if($product->stock <= 0) disabled @endif class="flex-1 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center px-8 py-4 bg-gray-900 dark:bg-white text-white dark:text-gray-900 rounded-full font-medium tracking-wide hover:bg-gray-800 dark:hover:bg-gray-100 transition focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 dark:focus:ring-offset-gray-800">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                    Add to Cart
                                </button>
                            </div>
                        </form>

                        @if(session('success'))
                            <div class="mt-6 p-4 text-sm text-green-800 rounded-2xl bg-green-50 dark:bg-gray-800 dark:text-green-400 border border-green-200 dark:border-green-800" role="alert">
                                {{ session('success') }}
                            </div>
                        @endif
                        @if($errors->any())
                            <div class="mt-6 p-4 text-sm text-red-800 rounded-2xl bg-red-50 dark:bg-gray-800 dark:text-red-400 border border-red-200 dark:border-red-800" role="alert">
                                {{ $errors->first() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
