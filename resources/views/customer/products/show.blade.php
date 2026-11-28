<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->title }} | CanDeliver</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body class="bg-stone-50 text-stone-900">

<nav class="bg-white border-b px-5 py-4">
    <div class="max-w-6xl mx-auto flex justify-between">
        <a href="{{ route('home') }}" class="text-xl font-bold text-emerald-700">
            CanDeliver.
        </a>

        <a href="{{ route('customer.products.index') }}"
           class="text-sm text-emerald-700">
            Browse products
        </a>
    </div>
</nav>

<main class="max-w-6xl mx-auto px-4 py-8">

    <div class="mb-6 text-sm text-stone-500">
        <a href="{{ route('customer.products.index') }}">Products</a>
        / {{ $product->title }}
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

        {{-- Images --}}
        <div>
            <div class="bg-white rounded-xl overflow-hidden border aspect-square">
                @if($product->primaryImage)
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::disk($product->primaryImage->disk ?: 'public')->url($product->primaryImage->image_path) }}"
                        class="w-full h-full object-cover"
                        alt="{{ $product->title }}">
                @else
                    <div class="h-full flex items-center justify-center text-stone-300 text-6xl">
                        <i class="fa fa-image"></i>
                    </div>
                @endif
            </div>

            @if($product->images->count() > 1)
                <div class="grid grid-cols-4 gap-3 mt-3">
                    @foreach($product->images as $image)
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::disk($image->disk ?: 'public')->url($image->image_path) }}"
                            class="w-full aspect-square object-cover rounded-lg border"
                            alt="{{ $image->alt_text ?? $product->title }}">
                    @endforeach
                </div>
            @endif

            
        </div>

        

        {{-- Product information --}}
        <div>
            <div class="p-3">

                
@auth
    @if(auth()->id() !== $product->user_id && auth()->user()->hasRole('customer'))
        <a href="{{ route('customer.products.report', $product->id) }}"
           class="text-red-600 hover:text-red-700">
            <i class="fas fa-flag"></i>
            Report Listing
        </a>
    @endif
@endauth
            </div>
            <p class="text-sm text-emerald-700 font-medium">
                {{ $product->category?->name }}
            </p>

            <h1 class="text-3xl font-bold mt-2">
                {{ $product->title }}
            </h1>

            <p class="text-3xl font-bold text-emerald-700 mt-5">
                {{ $product->currency ?? 'KES' }}
                {{ number_format((float) $product->price, 2) }}
            </p>

            <p class="text-sm text-stone-500 mt-2">
                {{ ucfirst(str_replace('_', ' ', $product->price_type ?? 'fixed')) }}
            </p>

            <div class="border-y py-5 my-6 space-y-3 text-sm">
                <p>
                    <strong>Condition:</strong>
                    {{ ucfirst(str_replace('_', ' ', $product->condition)) }}
                </p>

                <p>
                    <strong>Location:</strong>
                    {{ $product->town }}, {{ $product->county }}
                    @if($product->area)
                        - {{ $product->area }}
                    @endif
                </p>

                <p>
                    <strong>Views:</strong>
                    {{ number_format($product->views_count) }}
                </p>
            </div>

            <h2 class="font-bold text-lg mb-2">Description</h2>

            <p class="text-stone-600 leading-7 whitespace-pre-line">
                {{ $product->description }}
            </p>

            

            {{-- Seller --}}
            @php
                $seller = $product->user?->sellerProfile;
                $sellerName = $seller?->display_name
                    ?? $product->user?->name
                    ?? 'CanDeliver seller';

                $contactMethods = $seller?->preferred_contact_methods ?? [];
            @endphp

            <div class="bg-white border rounded-xl p-5 mt-8">

                <h2 class="font-bold mb-4">Seller information</h2>

                <p class="font-semibold">{{ $sellerName }}</p>

                @if($seller?->business_name)
                    <p class="text-sm text-stone-500">
                        {{ $seller->business_name }}
                    </p>
                @endif

                <p class="text-sm text-stone-500 mt-1">
                    {{ $seller?->town ?? $product->town }},
                    {{ $seller?->county ?? $product->county }}
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-5">

                    @if(in_array('phone', $contactMethods) && $seller?->public_phone)
                        <a href="tel:{{ $seller->public_phone }}"
                           class="text-center bg-emerald-700 text-white py-3 rounded-lg">
                            <i class="fa fa-phone mr-2"></i>
                            Call seller
                        </a>
                    @endif

                    @if(in_array('whatsapp', $contactMethods) && $seller?->whatsapp_number)
                        @php
                            $whatsappNumber = preg_replace('/\D/', '', $seller->whatsapp_number);
                            if (str_starts_with($whatsappNumber, '0')) {
                                $whatsappNumber = '254' . substr($whatsappNumber, 1);
                            }
                        @endphp

                        <a href="https://wa.me/{{ $whatsappNumber }}"
                           target="_blank"
                           rel="noopener"
                           class="text-center bg-green-600 text-white py-3 rounded-lg">
                            <i class="fab fa-whatsapp mr-2"></i>
                            WhatsApp
                        </a>
                    @endif


                </div>

                <div class="bg-white border rounded-xl p-5 mt-6">

    <div class="flex items-center justify-between">

        <div>
            <p class="text-sm text-gray-500">Sold by</p>

            <h3 class="font-semibold text-gray-900">
                {{ $product->user->sellerProfile->display_name
                    ?? $product->user->name }}
            </h3>
        </div>

        <a href="{{ route('customer.sellers.profile', $product->user_id) }}"
           class="text-emerald-600 font-semibold hover:underline">
            View Profile →
        </a>

    </div>

</div>

                
            </div>

        </div>

       

    </div>

</main>

</body>
</html>