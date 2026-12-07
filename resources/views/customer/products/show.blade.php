@extends('layouts.app')

@section('title', $product->title . ' | CanDeliver')

@section('content')

    @php
        $seller = $product->user?->sellerProfile;

        $sellerName = $seller?->display_name ?? ($product->user?->name ?? 'CanDeliver seller');

        $contactMethods = $seller?->preferred_contact_methods ?? [];

        $showContacts = session('show_seller_contacts', false);
    @endphp

    <div class="bg-stone-50 text-stone-900 min-h-screen">

        <main class="max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-8">

            {{-- Breadcrumb --}}
            <div class="mb-6 text-sm text-stone-500">
                <a href="{{ route('products.index') }}" class="hover:text-emerald-700">
                    Products
                </a>

                <span class="mx-2">/</span>

                <span class="text-stone-800">
                    {{ $product->title }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-10">

                {{-- PRODUCT IMAGES --}}
                <div>

                    <div class="bg-white rounded-xl overflow-hidden border aspect-square">

                        @if ($product->primaryImage)
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk($product->primaryImage->disk ?: 'public')->url($product->primaryImage->image_path) }}"
                                class="w-full h-full object-cover" alt="{{ $product->title }}">
                        @else
                            <div
                                class="h-full flex items-center justify-center
                                    text-stone-300 text-6xl">
                                <i class="fa fa-image"></i>
                            </div>
                        @endif

                    </div>

                    {{-- Thumbnail images --}}
                    @if ($product->images->count() > 1)

                        <div class="grid grid-cols-4 gap-3 mt-3">

                            @foreach ($product->images as $image)
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk($image->disk ?: 'public')->url($image->image_path) }}"
                                    class="w-full aspect-square object-cover
                                       rounded-lg border bg-white"
                                    alt="{{ $image->alt_text ?? $product->title }}">
                            @endforeach

                        </div>

                    @endif

                </div>


                {{-- PRODUCT INFORMATION --}}
                <div>

                    {{-- Report Listing --}}
                    @auth
                        @if (auth()->id() !== $product->user_id && auth()->user()->hasRole('customer'))
                            <div class="mb-5 text-right">

                                <a href="{{ route('customer.products.report', $product->id) }}"
                                    class="text-sm text-red-600 hover:text-red-700">

                                    <i class="fas fa-flag mr-1"></i>
                                    Report Listing

                                </a>

                            </div>
                        @endif
                    @endauth


                    <p class="text-sm text-emerald-700 font-medium">
                        {{ $product->category?->name }}
                    </p>

                    <h1 class="text-2xl sm:text-3xl font-bold mt-2">
                        {{ $product->title }}
                    </h1>

                    {{-- Price --}}
                    <p class="text-2xl sm:text-3xl font-bold text-emerald-700 mt-5">

                        @if ($product->price_type === 'free')
                            Free
                        @elseif($product->price_type === 'contact')
                            Contact Seller
                        @else
                            {{ $product->currency ?? 'KES' }}
                            {{ number_format((float) $product->price, 2) }}
                        @endif

                    </p>

                    <p class="text-sm text-stone-500 mt-2">
                        {{ ucfirst(str_replace('_', ' ', $product->price_type ?? 'fixed')) }}
                    </p>


                    {{-- Product details --}}
                    <div class="border-y py-5 my-6 space-y-3 text-sm">

                        <p>
                            <strong>Condition:</strong>
                            {{ ucfirst(str_replace('_', ' ', $product->condition)) }}
                        </p>

                        <p>
                            <strong>Location:</strong>
                            {{ $product->town }}, {{ $product->county }}

                            @if ($product->area)
                                - {{ $product->area }}
                            @endif
                        </p>

                        <p>
                            <strong>Views:</strong>
                            {{ number_format($product->views_count) }}
                        </p>

                    </div>


                    {{-- Description --}}
                    <h2 class="font-bold text-lg mb-2">
                        Description
                    </h2>

                    <p class="prose prose-sm text-stone-600 leading-7 whitespace-pre-line">
                        {!! $product->description !!}
                    </p>


                    {{-- SELLER INFORMATION --}}
                    <div class="bg-white border rounded-xl p-5 mt-8 shadow-sm">

                        <h2 class="font-bold text-lg mb-4">
                            Seller Information
                        </h2>

                        <div class="flex items-center gap-3">

                            @if ($seller?->profile_photo)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($seller->profile_photo) }}"
                                    class="w-12 h-12 rounded-full object-cover" alt="{{ $sellerName }}">
                            @else
                                <div
                                    class="w-12 h-12 rounded-full bg-emerald-100
                                        text-emerald-700 flex items-center
                                        justify-center font-bold text-lg">

                                    {{ strtoupper(substr($sellerName, 0, 1)) }}

                                </div>
                            @endif

                            <div>

                                <p class="font-semibold text-stone-900">
                                    {{ $sellerName }}
                                </p>

                                @if ($seller?->business_name)
                                    <p class="text-sm text-stone-500">
                                        {{ $seller->business_name }}
                                    </p>
                                @else
                                    <p class="text-sm text-stone-500">
                                        Marketplace Seller
                                    </p>
                                @endif

                            </div>

                        </div>


                        <div class="flex gap-4  align-center text-sm text-stone-500 mt-3">

                            <i class="fas fa-map-marker-alt mr-1"></i>


                            <span>{{ $seller?->county->name }}
                                {{ $seller?->subCounty->name }}
                                {{ $seller?->ward->name }}

                        </div>


                        {{-- CONTACT DETAILS --}}
                        <div class="mt-5">

                            @if ($showContacts && auth()->check())

                                <div
                                    class="bg-emerald-50 border border-emerald-100
                                        rounded-xl p-4">

                                    <h3 class="font-semibold text-emerald-800 mb-4">

                                        <i class="fas fa-address-card mr-2"></i>
                                        Seller Contact Details

                                    </h3>


                                    {{-- Phone --}}
                                    @if (in_array('phone', $contactMethods) && $seller?->public_phone)
                                        <div class="mb-4">

                                            <p class="text-xs text-stone-500 mb-1">
                                                Phone Number
                                            </p>

                                            <a href="tel:{{ $seller->public_phone }}" class="font-semibold text-stone-800">

                                                <i class="fas fa-phone text-emerald-700 mr-2"></i>

                                                {{ $seller->public_phone }}

                                            </a>

                                        </div>
                                    @endif


                                    {{-- WhatsApp --}}
                                    @if (in_array('whatsapp', $contactMethods) && $seller?->whatsapp_number)
                                        @php
                                            $whatsappNumber = preg_replace('/\D/', '', $seller->whatsapp_number);

                                            if (str_starts_with($whatsappNumber, '0')) {
                                                $whatsappNumber = '254' . substr($whatsappNumber, 1);
                                            }
                                        @endphp

                                        <div class="mb-4">

                                            <p class="text-xs text-stone-500 mb-1">
                                                WhatsApp
                                            </p>

                                            <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank"
                                                rel="noopener noreferrer" class="font-semibold text-green-700">

                                                <i class="fab fa-whatsapp mr-2"></i>

                                                {{ $seller->whatsapp_number }}

                                            </a>

                                        </div>
                                    @endif


                                    {{-- No contact information --}}
                                    @if (
                                        !(in_array('phone', $contactMethods) && $seller?->public_phone) &&
                                            !(in_array('whatsapp', $contactMethods) && $seller?->whatsapp_number))
                                        <p class="text-sm text-stone-600">
                                            The seller has not provided public contact details.
                                        </p>
                                    @endif

                                </div>
                            @else
                                {{-- Hidden contact information --}}
                                <a href="{{ route('products.contact', $product->slug) }}"
                                    class="flex items-center justify-center gap-2
                                      w-full bg-emerald-700 hover:bg-emerald-800
                                      text-white font-semibold py-3 rounded-lg
                                      transition">

                                    <i class="fas fa-phone-alt"></i>

                                    View Contact

                                </a>

                                <p class="text-xs text-center text-stone-500 mt-3">

                                    <i class="fas fa-lock mr-1"></i>

                                    Sign in to view seller contact details.

                                </p>

                            @endif

                        </div>


                        {{-- Seller profile --}}
                        <div class="border-t mt-5 pt-4">

                            <div class="flex items-center justify-between gap-3">

                                <div>

                                    <p class="text-xs text-stone-500">
                                        Sold by
                                    </p>

                                    <h3 class="font-semibold">
                                        {{ $sellerName }}
                                    </h3>

                                </div>

                                <a href="{{ route('customer.sellers.profile', $product->user_id) }}"
                                    class="text-sm text-emerald-700
                                      font-semibold hover:underline whitespace-nowrap">

                                    View Profile
                                    <i class="fas fa-arrow-right ml-1"></i>

                                </a>

                            </div>

                        </div>

                    </div>


                    {{-- Safety tips --}}
                    <div class="bg-amber-50 border border-amber-100
                            rounded-xl p-5 mt-6">

                        <h3 class="font-semibold text-amber-800 mb-2">
                            <i class="fas fa-shield-alt mr-2"></i>
                            Stay Safe
                        </h3>

                        <ul class="text-sm text-amber-900 space-y-2">

                            <li>• Meet sellers in safe public places.</li>

                            <li>• Inspect products before making payment.</li>

                            <li>• Avoid paying before verifying the product.</li>

                        </ul>

                    </div>

                </div>

            </div>

        </main>

    </div>

@endsection
