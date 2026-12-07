


@extends('layouts.app')

@section('content')

@php
    $profile = $seller->sellerProfile;
    $location = collect([
        $profile->area,
        $profile->town,
        $profile->county
    ])->filter()->implode(', ');
@endphp

<div class="bg-gray-50 min-h-screen">

    <div class="max-w-7xl mx-auto px-4 py-8">

        {{-- Seller Header --}}
        <div class="bg-white rounded-2xl border shadow-sm p-6 md:p-8">

            <div class="flex flex-col md:flex-row gap-6">

                {{-- Profile Picture --}}
                <div class="shrink-0">

                    @if($profile->profile_photo)
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::url($profile->profile_photo) }}"
                            alt="{{ $profile->display_name }}"
                            class="w-28 h-28 rounded-full object-cover border-4 border-amber-100"
                        >
                    @else
                        <div class="w-28 h-28 rounded-full bg-emerald-100
                                    flex items-center justify-center
                                    text-emerald-700 text-4xl font-bold">
                            {{ strtoupper(substr($profile->display_name ?: $seller->name, 0, 1)) }}
                        </div>
                    @endif

                </div>

                {{-- Seller Information --}}
                <div class="flex-1">

                    <div class="flex flex-wrap items-center gap-3">

                        <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                            {{ $profile->display_name ?: $seller->name }}
                        </h1>

                        {{-- Optional verification badge --}}
                        @if($profile->verification_status === 'verified')
                            <span class="bg-emerald-100 text-emerald-700
                                         px-3 py-1 rounded-full text-xs font-semibold">
                                <i class="fas fa-check-circle mr-1"></i>
                                Verified Seller
                            </span>
                        @endif

                    </div>

                    <p class="text-gray-500 mt-2 flex items-center gap-2">
                        <i class="fas fa-map-marker-alt text-emerald-600"></i>
                        {{ $location ?: 'Location not provided' }}
                    </p>

                    <p class="text-sm text-gray-400 mt-2">
                        Member since {{ $seller->created_at->format('M Y') }}
                    </p>

                    <p class="text-gray-600 mt-4 leading-relaxed">
                        {{ $profile->bio ?: 'This seller has not added a description yet.' }}
                    </p>

                    {{-- Statistics --}}
                    <div class="flex flex-wrap gap-8 mt-6">

                        <div>
                            <p class="text-2xl font-bold text-gray-900">
                                {{ $totalListings }}
                            </p>
                            <p class="text-sm text-gray-500">
                                Active Listings
                            </p>
                        </div>

                        <div>
                            <p class="text-2xl font-bold text-emerald-600">
                                {{ $profile->verification_status === 'verified' ? 'Yes' : 'No' }}
                            </p>
                            <p class="text-sm text-gray-500">
                                Verified
                            </p>
                        </div>

                    </div>

                </div>

                {{-- Actions --}}
                <div class="flex flex-col gap-3 md:w-48">

                    <a href="#seller-products"
                       class="bg-amber-500 hover:bg-amber-600
                              text-white text-center font-semibold
                              py-3 px-4 rounded-lg">
                        View Products
                    </a>

                    @auth
                        @if(auth()->user()->hasRole('customer')
                            && auth()->id() !== $seller->id)

                            <a href="{{ route('customer.sellers.report', $seller->id) }}"
                               class="border border-red-200 text-red-600
                                      hover:bg-red-50 text-center
                                      py-3 px-4 rounded-lg">
                                <i class="fas fa-flag mr-1"></i>
                                Report Seller
                            </a>

                        @endif
                    @else
                        <a href="{{ route('login') }}"
                           class="border border-gray-200 text-gray-600
                                  text-center py-3 px-4 rounded-lg">
                            Sign in to report
                        </a>
                    @endauth

                </div>

            </div>

            @auth
    @if(auth()->id() !== $seller->id)
        <a href="{{ route('customer.sellers.report', $seller->id) }}"
           class="text-red-600 hover:text-red-700">
            <i class="fas fa-flag"></i>
            Report Seller
        </a>
    @endif
@endauth

        </div>


        {{-- Seller Products --}}
        <div id="seller-products" class="mt-10">

            <div class="flex justify-between items-center mb-6">

                <div>
                    <h2 class="text-2xl font-bold text-gray-900">
                        Products by {{ $profile->display_name ?: $seller->name }}
                    </h2>

                    <p class="text-gray-500 mt-1">
                        Browse available products from this seller.
                    </p>
                </div>

                <span class="text-sm text-gray-500">
                    {{ $totalListings }} listings
                </span>

            </div>

            @if($products->count())

                <div class="grid grid-cols-2 md:grid-cols-3
                            lg:grid-cols-4 gap-4">

                    @foreach($products as $product)

                        <div class="bg-white border rounded-xl
                                    overflow-hidden hover:shadow-md transition">

                            {{-- Product Image --}}
                            <a href="{{ route('products.show', $product->slug) }}">

                                @if($product->primaryImage)
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk($product->primaryImage->disk ?: 'public')->url($product->primaryImage->image_path) }}"
                                        alt="{{ $product->title }}"
                                        class="w-full h-44 object-cover"
                                    >
                                @else
                                    <div class="w-full h-44 bg-gray-100
                                                flex items-center justify-center">
                                        <i class="fas fa-image text-3xl text-gray-400"></i>
                                    </div>
                                @endif

                            </a>

                            <div class="p-4">

                                <p class="text-xs text-emerald-600 mb-2">
                                    {{ $product->category?->name ?? 'General' }}
                                </p>

                                <a href="{{ route('products.show', $product->slug) }}"
                                   class="font-semibold text-gray-800
                                          hover:text-emerald-600 line-clamp-2">
                                    {{ $product->title }}
                                </a>

                                <p class="text-lg font-bold text-gray-900 mt-3">
                                    {{ $product->currency ?? 'KES' }}
                                    {{ number_format($product->price) }}
                                </p>

                                <p class="text-xs text-gray-500 mt-2">
                                    <i class="fas fa-map-marker-alt"></i>
                                    {{ $product->town ?: $product->county ?: 'Location unavailable' }}
                                </p>

                            </div>

                        </div>

                    @endforeach

                </div>

                <div class="mt-8">
                    {{ $products->links() }}
                </div>

            @else

                <div class="bg-white border rounded-xl p-12 text-center">

                    <i class="fas fa-box-open text-5xl text-gray-300"></i>

                    <h3 class="text-lg font-semibold mt-4">
                        No active listings
                    </h3>

                    <p class="text-gray-500 mt-2">
                        This seller has no published products at the moment.
                    </p>

                </div>

            @endif

        </div>

    </div>

</div>

@endsection
