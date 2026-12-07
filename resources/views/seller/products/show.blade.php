
@extends('layouts.seller')

@section('title', 'Product Details')
@section('page-heading', 'Product Details')

@section('content')

@php
    use Illuminate\Support\Facades\Storage;

    $statusStyles = [
        'published' => 'bg-green-100 text-green-700 border-green-200',
        'pending' => 'bg-amber-100 text-amber-700 border-amber-200',
        'rejected' => 'bg-red-100 text-red-700 border-red-200',
        'draft' => 'bg-gray-100 text-gray-700 border-gray-200',
    ];

    $statusClass = $statusStyles[$product->status]
        ?? 'bg-gray-100 text-gray-700 border-gray-200';

    $contactPreferences = $product->contact_preferences ?? [];

    if (!is_array($contactPreferences)) {
        $contactPreferences = [];
    }

    $images = $product->images;

    $mainImage = $product->primaryImage
        ?? $images->first();
@endphp

<div class="space-y-6">

    {{-- Top navigation and actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('seller.products.index') }}"
               class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-emerald-700 mb-3">
                <i class="fas fa-arrow-left"></i>
                Back to My Products
            </a>

            <h2 class="text-2xl font-bold text-gray-900">
                {{ $product->title }}
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Product ID: #{{ $product->getKey() }}
                <span class="mx-2">·</span>
                Added {{ $product->created_at?->format('d M Y') }}
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('seller.products.edit', $product) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-700 text-white font-semibold hover:bg-emerald-800">
                <i class="fas fa-edit"></i>
                Edit Product
            </a>

            <form action="{{ route('seller.products.destroy', $product) }}"
                  method="POST"
                  onsubmit="return confirm('Are you sure you want to delete this product?')">
                @csrf
                @method('DELETE')

                <button type="submit"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-red-200 text-red-600 hover:bg-red-50 font-semibold">
                    <i class="fas fa-trash"></i>
                    Delete
                </button>
            </form>
            <a href="{{ route('seller.promotions.create', $product) }}"
            class="inline-flex items-center gap-2 bg-amber-100
                    text-amber-800 px-4 py-2 rounded-lg
                    hover:bg-amber-200 font-semibold text-sm">

                <i class="fa-solid fa-bullhorn"></i>
                Promote Product
            </a>
        </div>
    </div>

    {{-- Status and performance cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
            <p class="text-sm text-gray-500">Listing Status</p>

            <div class="mt-3">
                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border text-sm font-semibold {{ $statusClass }}">
                    <span class="w-2 h-2 rounded-full bg-current"></span>
                    {{ ucfirst($product->status) }}
                </span>
            </div>
        </div>

        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
            <p class="text-sm text-gray-500">Product Views</p>

            <div class="flex items-center gap-3 mt-2">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i class="fas fa-eye"></i>
                </div>

                <h3 class="text-2xl font-bold text-gray-900">
                    {{ number_format($product->views_count ?? 0) }}
                </h3>
            </div>
        </div>

        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
            <p class="text-sm text-gray-500">Listing Expiry</p>

            <div class="flex items-center gap-3 mt-2">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i class="fas fa-calendar-alt"></i>
                </div>

                <div>
                    @if($product->expires_at)
                        <h3 class="font-bold text-gray-900">
                            {{ $product->expires_at->format('d M Y') }}
                        </h3>
                        <p class="text-xs text-gray-500">
                            {{ $product->expires_at->isPast() ? 'Expired' : 'Expiry date' }}
                        </p>
                    @else
                        <h3 class="font-bold text-gray-900">No expiry set</h3>
                    @endif
                </div>
            </div>
        </div>

    </div>

    {{-- Rejection feedback --}}
    @if($product->status === 'rejected')
        <div class="bg-red-50 border border-red-200 rounded-2xl p-5">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-red-100 text-red-600 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-exclamation-circle"></i>
                </div>

                <div>
                    <h3 class="font-bold text-red-800">Product rejected</h3>

                    <p class="text-sm text-red-700 mt-1">
                        {{ $product->rejection_reason ?: 'No rejection reason was provided.' }}
                    </p>

                    @if($product->reviewed_at)
                        <p class="text-xs text-red-500 mt-2">
                            Reviewed on {{ $product->reviewed_at->format('d M Y, h:i A') }}
                        </p>
                    @endif

                    <a href="{{ route('seller.products.edit', $product) }}"
                       class="inline-flex items-center gap-2 mt-4 text-sm font-semibold text-red-800 hover:underline">
                        <i class="fas fa-edit"></i>
                        Edit and correct product
                    </a>
                </div>
            </div>
        </div>
    @endif

    {{-- Pending notice --}}
    @if($product->status === 'pending')
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-clock"></i>
                </div>

                <div>
                    <h3 class="font-bold text-amber-800">Awaiting admin review</h3>
                    <p class="text-sm text-amber-700 mt-1">
                        Your product has been submitted and is waiting for approval.
                        It will become visible to customers once it is published.
                    </p>
                </div>
            </div>
        </div>
    @endif

    {{-- Main product information --}}
    <div class="grid grid-cols-1 xl:grid-cols-5 gap-6">

        {{-- Image gallery --}}
        <div class="xl:col-span-2 bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-gray-900">Product Photos</h3>
                <span class="text-xs text-gray-500">
                    {{ $images->count() }} photo(s)
                </span>
            </div>

            @if($mainImage)
                <div class="aspect-square rounded-xl overflow-hidden bg-gray-100">
                    <img
                        id="mainProductImage"
                        src="{{ Storage::disk($mainImage->disk ?: 'public')->url($mainImage->image_path) }}"
                        alt="{{ $mainImage->alt_text ?: $product->title }}"
                        class="w-full h-full object-contain">
                </div>

                @if($images->count() > 1)
                    <div class="grid grid-cols-5 gap-2 mt-3">
                        @foreach($images as $image)
                            <button type="button"
                                    onclick="changeProductImage(this)"
                                    data-image="{{ Storage::disk($image->disk ?: 'public')->url($image->image_path) }}"
                                    class="product-thumbnail aspect-square rounded-lg overflow-hidden border-2 {{ $image->id === $mainImage->id ? 'border-emerald-600' : 'border-transparent' }} hover:border-emerald-500">
                                <img
                                    src="{{ Storage::disk($image->disk ?: 'public')->url($image->image_path) }}"
                                    alt="{{ $image->alt_text ?: $product->title }}"
                                    class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            @else
                <div class="aspect-square rounded-xl bg-gray-50 flex flex-col items-center justify-center text-gray-400">
                    <i class="fas fa-image text-5xl mb-3"></i>
                    <p class="text-sm">No product images uploaded</p>
                </div>
            @endif
        </div>

        {{-- Product summary --}}
        <div class="xl:col-span-3 bg-white border border-gray-100 rounded-2xl p-6 shadow-sm">

            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <p class="text-xs uppercase tracking-wide text-gray-400 font-semibold">
                        {{ $product->category?->name ?? 'Uncategorized' }}
                    </p>

                    <h3 class="text-2xl font-bold text-gray-900 mt-2">
                        {{ $product->title }}
                    </h3>
                </div>

                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusClass }}">
                    {{ ucfirst($product->status) }}
                </span>
            </div>

            <div class="mt-5">
                <p class="text-sm text-gray-500">Selling Price</p>

                <h2 class="text-3xl font-bold text-emerald-700 mt-1">
                    @if($product->price !== null)
                        {{ $product->currency ?? 'KES' }}
                        {{ number_format((float) $product->price, 2) }}
                    @else
                        Contact seller
                    @endif
                </h2>

                @if($product->price_type)
                    <p class="text-sm text-gray-500 mt-1">
                        {{ ucfirst(str_replace('_', ' ', $product->price_type)) }}
                    </p>
                @endif
            </div>

            <div class="border-t border-gray-100 my-6"></div>

            <h4 class="font-bold text-gray-900 mb-3">Description</h4>

            <div class="prose prose-sm text-sm text-gray-600 leading-7 whitespace-pre-line">
                 {!! $product->description !!}
            </div>

            <div class="border-t border-gray-100 my-6"></div>

            <h4 class="font-bold text-gray-900 mb-4">Product Information</h4>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div>
                    <p class="text-xs text-gray-400 mb-1">Condition</p>
                    <p class="text-sm font-semibold text-gray-800">
                        {{ $product->condition ? ucfirst(str_replace('_', ' ', $product->condition)) : 'Not specified' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-400 mb-1">Category</p>
                    <p class="text-sm font-semibold text-gray-800">
                        {{ $product->category?->name ?? 'Not specified' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-400 mb-1">County</p>
                    <p class="text-sm font-semibold text-gray-800">
                        {{ $product->county ?: 'Not specified' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-400 mb-1">Town</p>
                    <p class="text-sm font-semibold text-gray-800">
                        {{ $product->town ?: 'Not specified' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-400 mb-1">Area</p>
                    <p class="text-sm font-semibold text-gray-800">
                        {{ $product->area ?: 'Not specified' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-400 mb-1">Date Added</p>
                    <p class="text-sm font-semibold text-gray-800">
                        {{ $product->created_at?->format('d M Y, h:i A') }}
                    </p>
                </div>

            </div>
        </div>
    </div>

    {{-- Dynamic category attributes --}}
    <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm">
        <div class="mb-5">
            <h3 class="font-bold text-gray-900">Product Specifications</h3>
            <p class="text-sm text-gray-500 mt-1">
                Additional information provided for this product.
            </p>
        </div>

        @if($product->attributeValues->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($product->attributeValues as $attributeValue)
                    @php
                        $attribute = $attributeValue->categoryAttribute;

                        if (!$attribute) {
                            continue;
                        }

                        $value = match($attribute->input_type) {
                            'number' => $attributeValue->value_number,
                            'checkbox' => $attributeValue->value_json,
                            'boolean' => $attributeValue->value_boolean,
                            default => $attributeValue->value_text
                                ?? $attributeValue->value_number
                                ?? $attributeValue->value_json
                                ?? $attributeValue->value_boolean,
                        };

                        if (is_array($value)) {
                            $value = implode(', ', $value);
                        } elseif (is_bool($value)) {
                            $value = $value ? 'Yes' : 'No';
                        }
                    @endphp

                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-100">
                        <p class="text-xs text-gray-500 mb-1">
                            {{ $attribute->name }}
                        </p>

                        <p class="text-sm font-semibold text-gray-900">
                            {{ filled($value) ? $value : 'Not provided' }}
                        </p>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-10 bg-gray-50 rounded-xl">
                <i class="fas fa-list-alt text-3xl text-gray-300"></i>
                <p class="text-sm text-gray-500 mt-3">
                    No additional specifications provided.
                </p>
            </div>
        @endif
    </div>

    {{-- Contact preferences --}}
    <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm">
        <h3 class="font-bold text-gray-900">Contact Preferences</h3>
        <p class="text-sm text-gray-500 mt-1">
            How customers are allowed to contact you.
        </p>

        <div class="flex flex-wrap gap-3 mt-5">
            @forelse($contactPreferences as $preference)
                <div class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-100">
                    @if($preference === 'phone')
                        <i class="fas fa-phone"></i>
                    @elseif($preference === 'whatsapp')
                        <i class="fab fa-whatsapp"></i>
                    @else
                        <i class="fas fa-comment"></i>
                    @endif

                    <span class="text-sm font-semibold">
                        {{ ucfirst($preference) }}
                    </span>
                </div>
            @empty
                <p class="text-sm text-gray-500">
                    No contact preferences specified.
                </p>
            @endforelse
        </div>
    </div>

    {{-- Listing timeline --}}
    <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm">
        <h3 class="font-bold text-gray-900 mb-5">Listing Timeline</h3>

        <div class="space-y-5">

            <div class="flex gap-3">
                <div class="w-9 h-9 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-plus"></i>
                </div>

                <div>
                    <p class="text-sm font-semibold text-gray-900">Product created</p>
                    <p class="text-xs text-gray-500 mt-1">
                        {{ $product->created_at?->format('d M Y, h:i A') }}
                    </p>
                </div>
            </div>

            @if($product->published_at)
                <div class="flex gap-3">
                    <div class="w-9 h-9 rounded-full bg-green-50 text-green-600 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-check"></i>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-gray-900">Product published</p>
                        <p class="text-xs text-gray-500 mt-1">
                            {{ $product->published_at->format('d M Y, h:i A') }}
                        </p>
                    </div>
                </div>
            @endif

            @if($product->reviewed_at)
                <div class="flex gap-3">
                    <div class="w-9 h-9 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-clipboard-check"></i>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-gray-900">Product reviewed</p>
                        <p class="text-xs text-gray-500 mt-1">
                            {{ $product->reviewed_at->format('d M Y, h:i A') }}
                        </p>
                    </div>
                </div>
            @endif

            @if($product->updated_at && $product->updated_at->ne($product->created_at))
                <div class="flex gap-3">
                    <div class="w-9 h-9 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-edit"></i>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-gray-900">Last updated</p>
                        <p class="text-xs text-gray-500 mt-1">
                            {{ $product->updated_at->format('d M Y, h:i A') }}
                        </p>
                    </div>
                </div>
            @endif

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    function changeProductImage(button) {
        const mainImage = document.getElementById('mainProductImage');

        if (!mainImage) return;

        mainImage.src = button.dataset.image;

        document.querySelectorAll('.product-thumbnail').forEach(thumbnail => {
            thumbnail.classList.remove('border-emerald-600');
            thumbnail.classList.add('border-transparent');
        });

        button.classList.remove('border-transparent');
        button.classList.add('border-emerald-600');
    }
</script>
@endpush
