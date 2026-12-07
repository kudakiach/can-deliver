@extends('layouts.app')

@section('content')
{{-- HERO --}}
<section class="bg-primary text-white">
    <div class="max-w-7xl mx-auto px-4 py-12 md:py-16">

        <div class="max-w-2xl">
            <p class="text-emerald-100 text-sm font-semibold uppercase tracking-wider">
                Your local Marketplace
            </p>

            <h1 class="text-3xl md:text-5xl font-bold mt-3 leading-tight">
                Find what you need.
                <span class="text-amber-300">Buy from local sellers.</span>
            </h1>

            <p class="mt-4 text-emerald-50">
                Discover products from sellers across Kenya.
                Browse listings and contact sellers directly.
            </p>

            <a href="#products"
               class="inline-flex items-center mt-6 bg-accent text-stone-900 px-6 py-3 rounded-lg font-semibold hover:bg-amber-400">
                Explore products
                <i class="fa fa-arrow-down ml-2"></i>
            </a>
        </div>

    </div>
</section>


{{-- CATEGORY QUICK LINKS --}}
<section class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-4 py-5">

        <div class="flex items-center gap-3 overflow-x-auto pb-1">

            <a href="{{ route('products.index') }}"
               class="shrink-0 px-4 py-2 rounded-full text-sm font-medium
               {{ !request('category') ? 'bg-primary text-white' : 'bg-stone-100 hover:bg-soft' }}">
                All products
            </a>

            @foreach($categories as $category)

                <a href="{{ route('products.index', array_merge(request()->except('page'), ['category' => $category->id])) }}"
                   class="shrink-0 px-4 py-2 rounded-full text-sm font-medium
                   {{ request('category') == $category->id ? 'bg-primary text-white' : 'bg-stone-100 hover:bg-soft' }}">
                    {{ $category->name }}
                </a>
            @endforeach

        </div>

    </div>
</section>


{{-- MAIN CONTENT --}}
<main id="products" class="max-w-7xl mx-auto px-4 py-8">

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-7">

        {{-- FILTER SIDEBAR --}}
        <aside class="lg:col-span-1">

            <form action="{{ route('products.index') }}"
                  method="GET"
                  class="bg-white border border-stone-200 rounded-xl p-5">

                <div class="flex justify-between items-center mb-5">
                    <h2 class="font-bold text-lg">Filters</h2>

                    <a href="{{ route('products.index') }}"
                       class="text-sm text-primary hover:underline">
                        Clear all
                    </a>
                </div>

                {{-- Preserve search --}}
                @if(request('search'))
                    <input type="hidden"
                           name="search"
                           value="{{ request('search') }}">
                @endif

                {{-- Category --}}
                <div class="mb-6">
                    <label class="block text-sm font-semibold mb-2">
                        Category
                    </label>

                    <select name="category"
                            class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">

                        <option value="">All categories</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                {{-- County --}}
                <div class="mb-6">
                    <label class="block text-sm font-semibold mb-2">
                        Location / County
                    </label>

                    <select name="county"
                            class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">

                        <option value="">All counties</option>

                        @foreach($counties as $county)
                            <option value="{{ $county }}"
                                {{ request('county') == $county ? 'selected' : '' }}>
                                {{ $county }}
                            </option>
                        @endforeach

                    </select>
                </div>

                {{-- Price --}}
                <div class="mb-6">
                    <label class="block text-sm font-semibold mb-2">
                        Price range (KES)
                    </label>

                    <div class="grid grid-cols-2 gap-2">

                        <input type="number"
                               name="min_price"
                               value="{{ request('min_price') }}"
                               min="0"
                               placeholder="Min"
                               class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">

                        <input type="number"
                               name="max_price"
                               value="{{ request('max_price') }}"
                               min="0"
                               placeholder="Max"
                               class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">

                    </div>
                </div>

                {{-- Condition --}}
                <div class="mb-6">
                    <label class="block text-sm font-semibold mb-2">
                        Condition
                    </label>

                    <select name="condition"
                            class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">

                        <option value="">Any condition</option>

                        <option value="new" {{ request('condition') == 'new' ? 'selected' : '' }}>
                            Brand new
                        </option>

                        <option value="like_new" {{ request('condition') == 'like_new' ? 'selected' : '' }}>
                            Like new
                        </option>

                        <option value="used" {{ request('condition') == 'used' ? 'selected' : '' }}>
                            Used
                        </option>

                        <option value="refurbished" {{ request('condition') == 'refurbished' ? 'selected' : '' }}>
                            Refurbished
                        </option>

                    </select>
                </div>

                {{-- Sort --}}
                <div class="mb-6">
                    <label class="block text-sm font-semibold mb-2">
                        Sort by
                    </label>

                    <select name="sort"
                            class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">

                        <option value="latest" {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>
                            Latest listings
                        </option>

                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>
                            Price: Low to high
                        </option>

                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>
                            Price: High to low
                        </option>

                        <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>
                            Most viewed
                        </option>

                    </select>
                </div>

                <button type="submit"
                        class="w-full bg-primary text-white py-3 rounded-lg font-semibold hover:bg-emerald-800">
                    Apply filters
                </button>

            </form>

        </aside>


        {{-- PRODUCT LIST --}}
        <section class="lg:col-span-3">

            {{-- Heading and result count --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">

                <div>
                    <h2 class="text-2xl font-bold">
                        Browse products
                    </h2>

                    <p class="text-sm text-stone-500 mt-1">
                        {{ $products->total() }} products found
                        @if(request('search'))
                            for "{{ request('search') }}"
                        @endif
                    </p>
                </div>

                <span class="text-sm text-stone-500">
                    Page {{ $products->currentPage() }} of {{ $products->lastPage() }}
                </span>

            </div>


            {{-- PRODUCT GRID --}}
            @if($products->count())

                <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-5">

                    @foreach($products as $product)

                        @php
                            $imageUrl = $product->primaryImage
                                ? \Illuminate\Support\Facades\Storage::disk(
                                    $product->primaryImage->disk ?: 'public'
                                  )->url($product->primaryImage->image_path)
                                : null;

                            $seller = $product->user?->sellerProfile;
                            $sellerName = $seller?->display_name
                                ?? $product->user?->name
                                ?? 'CanDeliver seller';
                          
                                
                        @endphp

                        <article class="bg-white border border-stone-200 rounded-xl overflow-hidden hover:shadow-lg transition group">

                            {{-- Product image --}}
                            <a href="{{ route('products.show', $product->slug) }}"
                               class="block relative bg-stone-100 aspect-[4/3] overflow-hidden">

                                @if($imageUrl)
                                    <img src="{{ $imageUrl }}"
                                         alt="{{ $product->title }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-stone-300">
                                        <i class="fa fa-image text-5xl"></i>
                                    </div>
                                @endif

                                <span class="absolute top-3 left-3 bg-white/95 text-stone-700 text-xs font-semibold px-3 py-1 rounded-full">
                                    {{ str_replace('_', ' ', ucfirst($product->condition)) }}
                                </span>

                            </a>


                            {{-- Product details --}}
                            <div class="p-4">

                                <div class="text-xs text-stone-500 mb-2">
                                    {{ $product->category?->name ?? 'General' }}
                                    <span class="mx-1">•</span>
                                    {{ $product->town }}, {{ $product->county }}
                                </div>

                                <a href="{{ route('products.show', $product->slug) }}"
                                   class="font-semibold text-base line-clamp-2 hover:text-primary">
                                    {{ $product->title }}
                                </a>

                                <div class="mt-3 flex items-center justify-between gap-2">

                                    <div>
                                        <p class="text-xl font-bold text-primary">
                                            {{ $product->currency ?? 'KES' }}
                                            {{ number_format((float) $product->price, 0) }}
                                        </p>

                                        <p class="text-xs text-stone-500">
                                            {{ ucfirst($product->price_type ?? 'fixed') }}
                                        </p>
                                    </div>

                                    <a href="{{ route('products.show', $product->slug) }}"
                                       class="w-9 h-9 flex items-center justify-center rounded-full bg-soft text-primary hover:bg-primary hover:text-white transition">
                                        <i class="fa fa-arrow-right"></i>
                                    </a>

                                </div>

                                <div class="border-t border-stone-100 mt-4 pt-3 flex items-center justify-between">

                                    <div class="flex items-center gap-2 min-w-0">

                                        <div class="w-8 h-8 rounded-full bg-soft flex items-center justify-center text-primary shrink-0">
                                        @if($seller)  
                                            <img src="{{ $seller }}"
                                            alt="{{ $seller->display_name }}"
                                            loading="lazy"
                                            class="w-full h-full object-cover group-hover:scale-105 transition duration-300"> 
                                        @else 
                                            <i class="fa fa-user text-xs"></i>
                                        </div>
                                        @endif

                                        <!-- <div class="min-w-0">
                                            <p class="text-xs font-medium truncate">
                                                {{ $sellerName }}
                                            </p>

                                            <p class="text-xs text-stone-400">
                                                Seller
                                            </p>
                                        </div> -->

                                    </div>

                                    <!-- <span class="text-xs text-stone-400 shrink-0">
                                        <i class="fa fa-eye mr-1"></i>
                                        {{ number_format($product->views_count ?? 0) }}
                                    </span> -->

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

                {{-- PAGINATION --}}
                <div class="mt-8">
                    {{ $products->links() }}
                </div>

            @else

                {{-- EMPTY STATE --}}
                <div class="bg-white border border-stone-200 rounded-xl py-16 px-5 text-center">

                    <div class="w-20 h-20 mx-auto rounded-full bg-soft flex items-center justify-center text-primary text-3xl">
                        <i class="fa fa-box-open"></i>
                    </div>

                    <h3 class="text-xl font-bold mt-5">
                        No products found
                    </h3>

                    <p class="text-stone-500 mt-2 text-sm">
                        We couldn't find products matching your search or filters.
                    </p>

                    <a href="{{ route('products.index') }}"
                       class="inline-block mt-5 bg-primary text-white px-6 py-3 rounded-lg font-semibold hover:bg-emerald-800">
                        View all products
                    </a>

                </div>

            @endif

        </section>

    </div>

</main>

@endsection