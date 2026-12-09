
@extends('layouts.app')

@section('title', 'Discover Amazing Products | CanDeliver')

@section('content')

<!-- HERO SECTION -->
@auth
    @include('partials.banners.auth-banner')
@else
    @include('partials.banners.guest-banner')
@endauth

<!-- PROMOTED PRODUCTS - TOP PRIORITY -->
<section class="py-12 bg-white">

    <div class="max-w-7xl mx-auto px-4 lg:px-8">

        <div class="flex items-end justify-between mb-7">

            <div>
                <div class="flex items-center gap-2 text-amber-600
                            font-semibold text-sm mb-2">
                    <i class="fa-solid fa-bolt"></i>
                    SPECIAL OFFERS
                </div>

                <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900">
                    Promoted Products
                </h2>

                <p class="text-gray-500 text-sm mt-2">
                    Discover products sellers want you to see.
                </p>
            </div>

            <a href="{{ route('products.index') }}"
               class="text-emerald-700 font-semibold text-sm
                      hover:underline">
                Explore all <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>

        </div>


        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">

            @forelse($promotedProducts as $product)

                @include('partials.product-card', [
                    'product' => $product,
                    'promoted' => true
                ])

            @empty

                <div class="col-span-full bg-amber-50 rounded-2xl
                            border border-amber-100 p-8 text-center">

                    <i class="fa-solid fa-bullhorn text-amber-500
                              text-3xl mb-3"></i>

                    <h3 class="font-bold text-gray-800">
                        Exciting deals are coming!
                    </h3>

                    <p class="text-sm text-gray-500 mt-2">
                        Check back soon for promoted products from our sellers.
                    </p>

                </div>

            @endforelse

        </div>

    </div>
</section>


<!-- CATEGORIES -->
<section class="py-14 bg-[#FAFAF7]">

    <div class="max-w-7xl mx-auto px-4 lg:px-8">

        <div class="text-center mb-9">

            <span class="text-emerald-700 font-semibold text-sm">
                EXPLORE THE MARKETPLACE
            </span>

            <h2 class="text-2xl md:text-3xl font-extrabold mt-2">
                What are you looking for?
            </h2>

            <p class="text-gray-500 mt-2">
                Explore popular categories and discover something new.
            </p>

        </div>


        <div class="grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-6 gap-5">

            @foreach($categories as $category)

                <a href="{{ route('categories.show', $category->slug)}}"
                   class="group text-center">

                    <div class="mx-auto w-20 h-20 md:w-24 md:h-24
                                rounded-full bg-white shadow-sm
                                overflow-hidden border-4 border-white
                                group-hover:border-emerald-200
                                group-hover:shadow-lg transition">

                        @if($category->image)
                            <img src="{{ asset('storage/'.$category->image) }}"
                                 alt="{{ $category->name }}"
                                 class="w-full h-full object-cover
                                        group-hover:scale-110 transition duration-300">
                        @else
                            <div class="w-full h-full flex items-center
                                        justify-center bg-emerald-50">
                                <i class="fa-solid fa-layer-group
                                          text-emerald-700 text-2xl"></i>
                            </div>
                        @endif

                    </div>

                    <h3 class="font-semibold text-sm mt-3
                               group-hover:text-emerald-700">
                        {{ $category->name }}
                    </h3>

                </a>

            @endforeach

        </div>

    </div>
</section>


<!-- FEATURED PRODUCTS -->
<section class="py-14 bg-white">

    <div class="max-w-7xl mx-auto px-4 lg:px-8">

        <div class="flex items-end justify-between mb-8">

            <div>
                <span class="text-emerald-700 text-sm font-semibold">
                    HANDPICKED FOR YOU
                </span>

                <h2 class="text-2xl md:text-3xl font-extrabold mt-2">
                    Featured Products
                </h2>

                <p class="text-gray-500 text-sm mt-2">
                    Explore products worth checking out.
                </p>
            </div>

            <a href="{{ route('products.index') }}"
               class="text-emerald-700 font-semibold text-sm">
                View all <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>

        </div>


        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">

            @forelse($featuredProducts as $product)

                @include('partials.product-card', [
                    'product' => $product,
                    'promoted' => false
                ])

            @empty

                <div class="col-span-full text-center py-12
                            bg-gray-50 rounded-2xl">
                    <i class="fa-regular fa-star text-3xl text-gray-300"></i>
                    <p class="text-gray-500 mt-3">
                        Featured products will appear here.
                    </p>
                </div>

            @endforelse

        </div>

    </div>
</section>


<!-- NEW ARRIVALS -->



<!-- SELLER DISCOVERY -->
<section class="py-14 bg-white">

    <div class="max-w-7xl mx-auto px-4 lg:px-8">

        <div class="mb-8">
            <span class="text-emerald-700 text-sm font-semibold">
                MEET THE PEOPLE BEHIND THE PRODUCTS
            </span>

            <h2 class="text-2xl md:text-3xl font-extrabold mt-2">
                Discover Our Sellers
            </h2>

            <p class="text-gray-500 mt-2">
                Connect with sellers and explore what they have to offer.
            </p>
        </div>


        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">

            @forelse($sellers as $seller)

                <a href="{{ route('customer.sellers.profile', $seller->id) }}"
                   class="border border-gray-100 rounded-2xl p-5
                          text-center hover:shadow-lg
                          hover:border-emerald-200 transition">

                    <div class="w-20 h-20 mx-auto rounded-full
                                overflow-hidden bg-emerald-50 mb-4">

                        @if($seller->sellerProfile?->profile_photo)
                            <img src="{{ asset('storage/'.$seller->sellerProfile->profile_photo) }}"
                                 class="w-full h-full object-cover"
                                 alt="{{ $seller->name }}">
                        @else
                            <div class="w-full h-full flex items-center justify-center
                                        text-emerald-700 text-2xl">
                                <i class="fa-solid fa-store"></i>
                            </div>
                        @endif

                    </div>

                    <h3 class="font-bold text-gray-900">
                        {{ $seller->sellerProfile?->display_name ?? $seller->name }}
                    </h3>

                    <p class="text-xs text-gray-500 mt-1">
                        {{ $seller->sellerProfile?->town ?? 'Marketplace Seller' }}
                    </p>

                    <span class="inline-block mt-4 text-emerald-700
                                 text-xs font-semibold">
                        View Store <i class="fa-solid fa-arrow-right ml-1"></i>
                    </span>

                </a>

            @empty

                <div class="col-span-full text-center py-8 text-gray-500">
                    Discover our sellers soon.
                </div>

            @endforelse

        </div>

    </div>
</section>


@hasrole('seller')
   @include('partials.ctas.seller-cta')
@else
    @include('partials.ctas.guest-cta')
@endhasrole
@endsection
