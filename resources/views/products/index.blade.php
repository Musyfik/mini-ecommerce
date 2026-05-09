<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="font-light text-2xl text-gray-800 dark:text-gray-100 tracking-tight">
                {{ __('Discover Products') }}
            </h2>
            
            <form action="{{ route('products.index') }}" method="GET" class="flex gap-3">
                <select name="category" onchange="this.form.submit()" class="text-sm bg-transparent border-gray-300 dark:border-gray-700 dark:text-gray-300 focus:border-gray-900 focus:ring-0 rounded-full px-4 py-2">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="text-sm bg-transparent border-gray-300 dark:border-gray-700 dark:text-gray-300 focus:border-gray-900 focus:ring-0 rounded-full pl-4 pr-10 py-2 w-full md:w-64">
                    <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-3 sm:gap-4">
                @forelse($products as $product)
                    <div class="group bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-md transition-shadow flex flex-col">
                        <a href="{{ route('products.show', $product->slug) }}" class="block w-full h-[200px] bg-gray-100 dark:bg-gray-900 overflow-hidden">
                            <img src="{{ $product->image ?? 'https://via.placeholder.com/200x200.png?text=No+Image' }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                        </a>
                        <div class="flex flex-col flex-1 p-3">
                            <h3 class="text-sm text-gray-900 dark:text-gray-100 mb-1 leading-tight line-clamp-2 min-h-[2.5rem]">
                                <a href="{{ route('products.show', $product->slug) }}">
                                    {{ $product->name }}
                                </a>
                            </h3>
                            <div class="mt-1 font-bold text-gray-900 dark:text-white text-base">
                                ${{ number_format($product->price, 2) }}
                            </div>
                            <div class="mt-2 flex items-center text-[11px] text-gray-500 dark:text-gray-400">
                                <svg class="w-3 h-3 mr-1 text-indigo-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                {{ $product->category->name }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center text-gray-500 dark:text-gray-400">
                        <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <p class="text-lg">No products found matching your criteria.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
