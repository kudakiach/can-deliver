
@php
    $promoted = $promoted ?? false;
    $newArrival = $newArrival ?? false;

    // Change image_path if your ProductImage model uses another column.
    $image = $product->images->first()?->image_path;
@endphp

<div class="group bg-white rounded-2xl overflow-hidden
            border border-gray-100 hover:shadow-xl
            hover:border-emerald-100 transition duration-300">

    <!-- PRODUCT IMAGE -->
    <div class="relative overflow-hidden bg-gray-100">

        <a href="{{ route('products.show', $product->slug) }}">

            @if($image)
                <img src="{{ asset('storage/'.$image) }}"
                     alt="{{ $product->title }}"
                     class="w-full h-44 md:h-56 object-cover
                            group-hover:scale-105 transition duration-500">
            @else
                <div class="w-full h-44 md:h-56 flex items-center
                            justify-center bg-emerald-50">
                    <i class="fa-solid fa-image text-4xl text-emerald-200"></i>
                </div>
            @endif

        </a>

        <!-- PROMOTED BADGE -->
        @if($promoted)
            <span class="absolute top-3 left-3 bg-amber-400
                         text-gray-900 text-[10px] font-bold
                         px-3 py-1.5 rounded-full shadow">
                <i class="fa-solid fa-bolt mr-1"></i> PROMOTED
            </span>
        @elseif($newArrival)
            <span class="absolute top-3 left-3 bg-emerald-700
                         text-white text-[10px] font-bold
                         px-3 py-1.5 rounded-full">
                NEW ARRIVAL
            </span>
        @endif

        <!-- FAVOURITE BUTTON -->
        @auth
            <button type="button"
                    class="absolute top-3 right-3 w-9 h-9
                           rounded-full bg-white shadow
                           text-gray-500 hover:text-red-500
                           flex items-center justify-center"
                    aria-label="Add to favourites">
                <i class="fa-regular fa-heart"></i>
            </button>
        @else
            <a href="{{ route('login') }}"
               class="absolute top-3 right-3 w-9 h-9
                      rounded-full bg-white shadow text-gray-500
                      hover:text-red-500 flex items-center justify-center"
               aria-label="Login to add to favourites">
                <i class="fa-regular fa-heart"></i>
            </a>
        @endauth

    </div>


    <!-- PRODUCT DETAILS -->
    <div class="p-3 md:p-4">

        <p class="text-[11px] text-gray-400 mb-2">
            {{ $product->category?->name ?? 'Marketplace' }}
        </p>

        <a href="{{ route('products.show', $product->slug) }}">

            <h3 class="font-semibold text-gray-800 text-sm
                       line-clamp-2 min-h-10
                       group-hover:text-emerald-700">
                {{ $product->title }}
            </h3>

        </a>


        <!-- PRICE -->
        <div class="mt-3">

            @if($product->price_type === 'free')
                <span class="text-lg font-extrabold text-emerald-700">
                    FREE
                </span>

            @elseif($product->price_type === 'contact')
                <span class="text-sm font-bold text-gray-800">
                    Contact Seller
                </span>

            @else
                <span class="text-lg font-extrabold text-gray-900">
                    {{ $product->currency ?? 'KES' }}
                    {{ number_format((float) $product->price) }}
                </span>
            @endif

            @if($product->price_type === 'negotiable')
                <span class="block text-[11px] text-emerald-700 mt-1">
                    Negotiable
                </span>
            @endif

        </div>


        <!-- LOCATION -->
        <p class="text-xs text-gray-400 mt-3 truncate">
            <i class="fa-solid fa-location-dot mr-1"></i>
            {{ collect([$product->town, $product->county])->filter()->join(', ') ?: 'Kenya' }}
        </p>


        <!-- FOOTER -->
        <div class="flex items-center justify-between
                    border-t border-gray-100 mt-4 pt-3">

            <span class="text-[11px] text-gray-400">
                <i class="fa-regular fa-clock mr-1"></i>
                {{ $product->created_at->diffForHumans() }}
            </span>

            <a href="{{ route('products.show', $product->slug) }}"
               class="text-xs font-bold text-emerald-700
                      hover:text-emerald-900">
                View Details
                <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>

        </div>

    </div>
</div>
