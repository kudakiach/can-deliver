
@extends('layouts.app')

@section('title', $category->name . ' Products | CanDeliver')

@section('content')

<div class="max-w-7xl mx-auto px-4 lg:px-8 py-8">

    <!-- BREADCRUMB -->
    <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-emerald-700">
            Home
        </a>

        <i class="fa-solid fa-chevron-right text-xs"></i>

        <span class="text-gray-800 font-medium">
            {{ $category->name }}
        </span>
    </div>


    <!-- CATEGORY HEADER -->
    <div class="bg-emerald-950 rounded-2xl p-8 md:p-12 text-white mb-10">

        <div class="max-w-2xl">

            <span class="text-amber-400 text-sm font-semibold">
                EXPLORE OUR MARKETPLACE
            </span>

            <h1 class="text-3xl md:text-4xl font-extrabold mt-3">
                {{ $category->name }}
            </h1>

            <p class="text-emerald-100 mt-4 leading-7">
                {{ $category->description ??
                    'Discover amazing products and connect directly with sellers.' }}
            </p>

            <p class="text-sm text-emerald-200 mt-5">
                <i class="fa-solid fa-box-open mr-2"></i>
                {{ $products->total() }} products available
            </p>

        </div>

    </div>


    <!-- SUBCATEGORIES -->
    @if($subcategories->isNotEmpty())

        <section class="mb-12">

            <h2 class="text-xl font-bold mb-5">
                Explore {{ $category->name }}
            </h2>

            <div class="flex flex-wrap gap-3">

                @foreach($subcategories as $subcategory)

                    <a href="{{ route('categories.show', $subcategory->slug) }}"
                       class="bg-white border border-gray-200 rounded-full
                              px-5 py-3 text-sm font-medium
                              hover:bg-emerald-50 hover:border-emerald-300
                              hover:text-emerald-700 transition">

                        {{ $subcategory->name }}

                        <i class="fa-solid fa-arrow-right text-xs ml-2"></i>

                    </a>

                @endforeach

            </div>

        </section>

    @endif


    <!-- PRODUCTS -->
    <section>

        <div class="flex items-center justify-between mb-7">

            <div>
                <h2 class="text-2xl font-extrabold">
                    {{ $category->name }} Products
                </h2>

                <p class="text-gray-500 text-sm mt-1">
                    Browse products available from our sellers.
                </p>
            </div>

            <span class="text-sm text-gray-500">
                {{ $products->total() }} results
            </span>

        </div>


        @if($products->isNotEmpty())

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">

                @foreach($products as $product)

                    @include('partials.product-card', [
                        'product' => $product,
                        'promoted' => false
                    ])

                @endforeach

            </div>


            <!-- PAGINATION -->
            <div class="mt-10">
                {{ $products->links() }}
            </div>

        @else

            <!-- EMPTY STATE -->
            <div class="bg-white rounded-2xl border border-gray-100
                        text-center py-20 px-5">

                <div class="w-20 h-20 bg-emerald-50 rounded-full
                            flex items-center justify-center mx-auto mb-5">

                    <i class="fa-solid fa-box-open text-3xl text-emerald-700"></i>

                </div>

                <h3 class="text-xl font-bold text-gray-800">
                    No products found
                </h3>

                <p class="text-gray-500 mt-2">
                    There are currently no products listed in this category.
                    Check back later for new listings.
                </p>

                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-2 mt-6
                          bg-emerald-700 text-white px-6 py-3
                          rounded-xl font-semibold hover:bg-emerald-800">

                    <i class="fa-solid fa-house"></i>
                    Back to Homepage

                </a>

            </div>

        @endif

    </section>

</div>

@endsection
