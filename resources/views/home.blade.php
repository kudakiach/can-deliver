
@extends('layouts.app')

@section('title', 'Discover Amazing Products | CanDeliver')

@section('content')

<!-- HERO SECTION -->
<section class="relative overflow-hidden bg-emerald-950">

    <div class="absolute inset-0 opacity-20">
        <div class="absolute -right-20 -top-20 w-96 h-96 bg-emerald-400 rounded-full blur-3xl"></div>
        <div class="absolute -left-20 bottom-0 w-80 h-80 bg-amber-400 rounded-full blur-3xl"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 lg:px-8
                py-16 md:py-24">

        <div class="grid md:grid-cols-2 gap-10 items-center">

            <div class="text-white">

                <span class="inline-flex items-center gap-2
                             bg-white/10 border border-white/20
                             rounded-full px-4 py-2 text-sm mb-6">
                    <i class="fa-solid fa-sparkles text-amber-400"></i>
                    Discover. Connect. Shop.
                </span>

                <h1 class="text-4xl md:text-6xl font-extrabold
                           leading-tight mb-6">
                    Find what you love.
                    <span class="text-amber-400">Connect with sellers.</span>
                </h1>

                <p class="text-emerald-100 text-lg leading-8 mb-8 max-w-xl">
                    Explore amazing products from sellers around you.
                    Discover great deals, compare your options and
                    connect directly with the people selling them.
                </p>

                <!-- HERO SEARCH -->
               
                    

                    <a href="{{route('customer.create')}}">
                        <button type="submit"
                            class="bg-amber-500 hover:bg-amber-800
                                   text-emerald w-64 rounded-xl px-6 py-5
                                   font-semibold text-2xl">
                            Start Selling
                        </button>
                    </a>

               

                <div class="flex flex-wrap gap-5 mt-6 text-sm text-emerald-100">
                    <span><i class="fa-solid fa-circle-check text-amber-400 mr-2"></i>Discover great deals</span>
                    <span><i class="fa-solid fa-circle-check text-amber-400 mr-2"></i>Contact sellers directly</span>
                </div>

            </div>


            <!-- HERO IMAGE -->
            <div class="relative hidden md:block">

                <div class="rounded-3xl overflow-hidden shadow-2xl
                            border-4 border-white/10 rotate-1">

                    <img src="{{ asset('images/marketplace-hero.jpg') }}"
                         alt="Discover products on CanDeliver"
                         class="w-full h-[390px] object-cover">

                </div>

                <div class="absolute -bottom-6 -left-6 bg-white
                            rounded-2xl shadow-xl p-5 max-w-xs">

                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-amber-100 rounded-xl
                                    flex items-center justify-center">
                            <i class="fa-solid fa-bag-shopping
                                      text-amber-600 text-xl"></i>
                        </div>

                        <div>
                            <p class="font-bold text-gray-900">
                                Something for everyone
                            </p>
                            <p class="text-xs text-gray-500">
                                Start exploring today
                            </p>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
</section>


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


<!-- BECOME A SELLER CTA -->
<section class="py-16 bg-emerald-950">

    <div class="max-w-7xl mx-auto px-4 lg:px-8">

        <div class="grid md:grid-cols-2 gap-10 items-center">

            <div class="text-white">

                <span class="text-amber-400 font-semibold text-sm">
                    GROW YOUR BUSINESS
                </span>

                <h2 class="text-3xl md:text-4xl font-extrabold mt-3 leading-tight">
                    Have something to sell?
                    <span class="text-amber-400">Let's get started.</span>
                </h2>

                <p class="text-emerald-100 mt-5 leading-7">
                    Join CanDeliver, showcase your products,
                    reach more customers and connect directly
                    with people interested in what you sell.
                </p>

                <a href="{{ route('register') }}"
                   class="inline-flex items-center gap-3 mt-8
                          bg-amber-400 hover:bg-amber-500
                          text-gray-900 font-bold px-7 py-4 rounded-xl">

                    Become a Seller
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>


            <div class="bg-white/10 rounded-3xl p-8 border border-white/10">

                <div class="grid grid-cols-2 gap-5">

                    <div class="bg-white rounded-2xl p-5">
                        <i class="fa-solid fa-store text-emerald-700 text-2xl"></i>
                        <h3 class="font-bold mt-4">Your Store</h3>
                        <p class="text-xs text-gray-500 mt-2">
                            Create your seller profile.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-5">
                        <i class="fa-solid fa-camera text-emerald-700 text-2xl"></i>
                        <h3 class="font-bold mt-4">List Products</h3>
                        <p class="text-xs text-gray-500 mt-2">
                            Showcase what you sell.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-5">
                        <i class="fa-solid fa-bullhorn text-amber-500 text-2xl"></i>
                        <h3 class="font-bold mt-4">Promote Ads</h3>
                        <p class="text-xs text-gray-500 mt-2">
                            Get more visibility.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-5">
                        <i class="fa-solid fa-comments text-emerald-700 text-2xl"></i>
                        <h3 class="font-bold mt-4">Connect</h3>
                        <p class="text-xs text-gray-500 mt-2">
                            Talk directly to customers.
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </div>
</section>


@endsection
