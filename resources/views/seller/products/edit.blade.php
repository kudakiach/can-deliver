
@extends('layouts.app')

@section('title', 'Edit Product | CanDeliver')

@section('content')
@php
    $contactPreferences = old(
        'contact_preferences',
        $product->contact_preferences ?? []
    );

    if (!is_array($contactPreferences)) {
        $contactPreferences = [];
    }

    $existingImages = $product->images ?? collect();

    $attributeValues = $product->attributeValues ?? collect();
@endphp

<div class="min-h-screen bg-[#FAFAF7]">

    {{-- Header --}}
    <div class="border-b border-gray-100 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <div class="flex items-center gap-2 text-sm text-gray-500">
                        <a href="{{ route('seller.products.index') }}"
                           class="hover:text-emerald-700">
                            My Products
                        </a>
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                        <span class="text-gray-700">Edit Product</span>
                    </div>

                    <h1 class="mt-3 text-2xl font-bold text-[#1C1917] sm:text-3xl">
                        Edit your product
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        Update your listing information and keep your product details accurate.
                    </p>
                </div>

                <a href="{{ route('seller.products.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-5 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                    <i class="fa-solid fa-arrow-left"></i>
                    Back to My Products
                </a>

            </div>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">
                <i class="fa-solid fa-circle-check text-lg"></i>
                <p class="text-sm font-medium">{{ session('success') }}</p>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-5">
                <div class="flex items-center gap-2 font-semibold text-red-800">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    Please correct the following errors.
                </div>

                <ul class="mt-3 list-inside list-disc space-y-1 text-sm text-red-700">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('seller.products.update', $product) }}"
            method="POST"
            enctype="multipart/form-data"
            id="productEditForm"
        >
            @csrf
            @method('PUT')

            <div class="grid gap-8 lg:grid-cols-3">

                {{-- Main form --}}
                <div class="space-y-7 lg:col-span-2">

                    {{-- Basic information --}}
                    <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                        <div class="border-b border-gray-100 px-6 py-5">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                                    <i class="fa-solid fa-box-open"></i>
                                </div>

                                <div>
                                    <h2 class="font-bold text-[#1C1917]">
                                        Product Information
                                    </h2>
                                    <p class="text-xs text-gray-500">
                                        Provide accurate details about your product.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-5 p-6">

                            {{-- Product title --}}
                            <div>
                                <label for="title" class="mb-2 block text-sm font-semibold text-gray-700">
                                    Product title <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="title"
                                    name="title"
                                    value="{{ old('title', $product->title) }}"
                                    maxlength="180"
                                    required
                                    placeholder="e.g. Samsung Galaxy S24 Ultra"
                                    class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 @error('title') border-red-400 @enderror"
                                >

                                @error('title')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Category and condition --}}
                            <div class="grid gap-5 sm:grid-cols-2">

                                <div>
                                    <label for="category_id" class="mb-2 block text-sm font-semibold text-gray-700">
                                        Category <span class="text-red-500">*</span>
                                    </label>

                                    <select
                                        name="category_id"
                                        id="category_id"
                                        required
                                        class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                                    >
                                        <option value="">Select category</option>

                                        @foreach($categories as $category)
                                            <option
                                                value="{{ $category->id }}"
                                                @selected(old('category_id', $product->category_id) == $category->id)
                                            >
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('category_id')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="condition" class="mb-2 block text-sm font-semibold text-gray-700">
                                        Product condition <span class="text-red-500">*</span>
                                    </label>

                                    <select
                                        name="condition"
                                        id="condition"
                                        required
                                        class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                                    >
                                        <option value="new" @selected(old('condition', $product->condition) === 'new')>Brand New</option>
                                        <option value="used" @selected(old('condition', $product->condition) === 'used')>Used</option>
                                        <option value="refurbished" @selected(old('condition', $product->condition) === 'refurbished')>Refurbished</option>
                                    </select>

                                    @error('condition')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>

                            {{-- Description --}}
                            
{{-- Rich text product description --}}
<div>
    <div class="mb-2 flex items-center justify-between">
        <label class="text-sm font-semibold text-gray-700">
            Product description <span class="text-red-500">*</span>
        </label>
        <span class="text-xs text-gray-400">Describe your product clearly</span>
    </div>

    {{-- Hidden field submitted to Lxaravel --}}
    <input
        type="hidden"
        name="description"
        id="description"
        value="{{ old('description', $product->description) }}"
    >

    {{-- Rich text editor --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white focus-within:border-emerald-500 focus-within:ring-4 focus-within:ring-emerald-500/10">

        <div id="descriptionEditor" class="min-h-[250px] text-sm">
        </div>

    </div>

    <p class="mt-2 text-xs text-gray-400">
        You can use headings, bold text, bullet points and links to make your listing easier to read.
    </p>

    @error('description')
        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>


                        </div>
                    </section>

                    {{-- Pricing --}}
                    <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                        <div class="border-b border-gray-100 px-6 py-5">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                                    <i class="fa-solid fa-tag"></i>
                                </div>

                                <div>
                                    <h2 class="font-bold text-[#1C1917]">Pricing</h2>
                                    <p class="text-xs text-gray-500">
                                        Set your selling price and preferred pricing method.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-5 p-6">

                            <div>
                                <label class="mb-3 block text-sm font-semibold text-gray-700">
                                    Pricing type <span class="text-red-500">*</span>
                                </label>

                                <div class="grid gap-3 sm:grid-cols-2">

                                    @foreach([
                                        'fixed' => ['Fixed price', 'fa-lock', 'Set a specific selling price.'],
                                        'negotiable' => ['Negotiable', 'fa-comments', 'Allow buyers to negotiate.'],
                                        'free' => ['Free', 'fa-gift', 'Offer the product for free.'],
                                        'contact' => ['Contact for price', 'fa-phone', 'Buyers contact you for pricing.'],
                                    ] as $value => $option)

                                        <label class="pricing-option flex cursor-pointer items-start gap-3 rounded-xl border border-gray-200 p-4 transition hover:border-emerald-300">
                                            <input
                                                type="radio"
                                                name="price_type"
                                                value="{{ $value }}"
                                                @checked(old('price_type', $product->price_type) === $value)
                                                class="mt-1 h-4 w-4 border-gray-300 text-emerald-700 focus:ring-emerald-500"
                                            >

                                            <span>
                                                <span class="flex items-center gap-2 text-sm font-semibold text-gray-800">
                                                    <i class="fa-solid {{ $option[1] }} text-emerald-700"></i>
                                                    {{ $option[0] }}
                                                </span>
                                                <span class="mt-1 block text-xs text-gray-500">
                                                    {{ $option[2] }}
                                                </span>
                                            </span>
                                        </label>

                                    @endforeach

                                </div>

                                @error('price_type')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div id="priceFields" class="grid gap-5 sm:grid-cols-2">

                                <div>
                                    <label for="price" class="mb-2 block text-sm font-semibold text-gray-700">
                                        Price (KES)
                                    </label>

                                    <div class="relative">
                                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-semibold text-gray-500">
                                            KSh
                                        </span>

                                        <input
                                            type="number"
                                            name="price"
                                            id="price"
                                            min="0"
                                            step="0.01"
                                            value="{{ old('price', $product->price) }}"
                                            placeholder="0.00"
                                            class="w-full rounded-xl border border-gray-200 py-3 pl-14 pr-4 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                                        >
                                    </div>

                                    @error('price')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                                        Currency
                                    </label>

                                    <select
                                        name="currency"
                                        class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                                    >
                                        <option value="KES" @selected(old('currency', $product->currency) === 'KES')>KES - Kenyan Shilling</option>
                                    </select>
                                </div>

                            </div>

                            <p class="text-xs text-gray-400">
                                Price is required for fixed and negotiable listings. Free and contact-for-price listings do not require a price.
                            </p>

                        </div>
                    </section>

                    {{-- Category attributes --}}
                    @if(isset($attributes) && $attributes->isNotEmpty())
                        <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                            <div class="border-b border-gray-100 px-6 py-5">
                                <h2 class="font-bold text-[#1C1917]">
                                    Product Specifications
                                </h2>
                                <p class="mt-1 text-xs text-gray-500">
                                    Update the additional details for this category.
                                </p>
                            </div>

                            <div class="grid gap-5 p-6 sm:grid-cols-2">

                                @foreach($attributes as $attribute)
                                    @php
                                        $savedValue = $attributeValues->firstWhere('attribute_id', $attribute->id)?->value;
                                        $value = old('attributes.'.$attribute->id, $savedValue);
                                        $options = $attribute->options ?? [];

                                        if (is_string($options)) {
                                            $options = json_decode($options, true) ?? [];
                                        }
                                    @endphp

                                    <div>
                                        <label class="mb-2 block text-sm font-semibold text-gray-700">
                                            {{ $attribute->name }}
                                            @if($attribute->is_required)
                                                <span class="text-red-500">*</span>
                                            @endif
                                        </label>

                                        @if($attribute->input_type === 'select')
                                            <select
                                                name="attributes[{{ $attribute->id }}]"
                                                @required($attribute->is_required)
                                                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm outline-none focus:border-emerald-500"
                                            >
                                                <option value="">Select {{ strtolower($attribute->name) }}</option>
                                                @foreach($options as $option)
                                                    <option value="{{ $option }}" @selected($value == $option)>
                                                        {{ $option }}
                                                    </option>
                                                @endforeach
                                            </select>

                                        @elseif($attribute->input_type === 'textarea')
                                            <textarea
                                                name="attributes[{{ $attribute->id }}]"
                                                rows="3"
                                                @required($attribute->is_required)
                                                class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-emerald-500"
                                            >{{ $value }}</textarea>

                                        @elseif($attribute->input_type === 'checkbox')
                                            <input
                                                type="checkbox"
                                                name="attributes[{{ $attribute->id }}]"
                                                value="1"
                                                @checked($value)
                                                class="h-4 w-4 rounded border-gray-300 text-emerald-700 focus:ring-emerald-500"
                                            >

                                        @else
                                            <input
                                                type="{{ in_array($attribute->input_type, ['number', 'date', 'text']) ? $attribute->input_type : 'text' }}"
                                                name="attributes[{{ $attribute->id }}]"
                                                value="{{ $value }}"
                                                @required($attribute->is_required)
                                                class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-emerald-500"
                                            >
                                        @endif

                                        @error('attributes.'.$attribute->id)
                                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                @endforeach

                            </div>
                        </section>
                    @endif

                    {{-- Location --}}
                    <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                        <div class="border-b border-gray-100 px-6 py-5">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>

                                <div>
                                    <h2 class="font-bold text-[#1C1917]">Product Location</h2>
                                    <p class="text-xs text-gray-500">
                                        Help customers find products in their area.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="grid gap-5 p-6 sm:grid-cols-2">

                            <div>
                                <label for="county" class="mb-2 block text-sm font-semibold text-gray-700">
                                    County <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="county"
                                    id="county"
                                    value="{{ old('county', $product->county) }}"
                                    required
                                    placeholder="e.g. Nairobi"
                                    class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-emerald-500"
                                >

                                @error('county')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="town" class="mb-2 block text-sm font-semibold text-gray-700">
                                    Town / City <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="town"
                                    id="town"
                                    value="{{ old('town', $product->town) }}"
                                    required
                                    placeholder="e.g. Westlands"
                                    class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-emerald-500"
                                >

                                @error('town')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label for="area" class="mb-2 block text-sm font-semibold text-gray-700">
                                    Estate / Area
                                </label>

                                <input
                                    type="text"
                                    name="area"
                                    id="area"
                                    value="{{ old('area', $product->area) }}"
                                    placeholder="e.g. Kilimani"
                                    class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-emerald-500"
                                >

                                @error('area')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </section>

                    {{-- Contact preferences --}}
                    <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                        <div class="border-b border-gray-100 px-6 py-5">
                            <h2 class="font-bold text-[#1C1917]">Contact Preferences</h2>
                            <p class="mt-1 text-xs text-gray-500">
                                Select how customers can contact you.
                            </p>
                        </div>

                        <div class="grid gap-4 p-6 sm:grid-cols-3">

                            @foreach([
                                'phone' => ['fa-phone', 'Phone call'],
                                'whatsapp' => ['fa-brands fa-whatsapp', 'WhatsApp'],
                                'chat' => ['fa-comments', 'Platform chat'],
                            ] as $value => $option)

                                <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-gray-200 p-4 transition hover:border-emerald-300">
                                    <input
                                        type="checkbox"
                                        name="contact_preferences[]"
                                        value="{{ $value }}"
                                        @checked(in_array($value, $contactPreferences))
                                        class="h-4 w-4 rounded border-gray-300 text-emerald-700 focus:ring-emerald-500"
                                    >

                                    <span class="flex items-center gap-2 text-sm font-medium text-gray-700">
                                        <i class="{{ $option[0] }} text-emerald-700"></i>
                                        {{ $option[1] }}
                                    </span>
                                </label>

                            @endforeach

                        </div>

                        @error('contact_preferences')
                            <p class="px-6 pb-4 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </section>

                    {{-- Images --}}
                    <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                        <div class="border-b border-gray-100 px-6 py-5">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 text-purple-700">
                                    <i class="fa-solid fa-images"></i>
                                </div>

                                <div>
                                    <h2 class="font-bold text-[#1C1917]">Product Images</h2>
                                    <p class="text-xs text-gray-500">
                                        Manage your existing photos and upload new ones.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="p-6">

                            <h3 class="mb-3 text-sm font-semibold text-gray-700">
                                Existing images
                            </h3>

                            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4">

                                @forelse($existingImages as $image)
                                    <div class="group relative overflow-hidden rounded-xl border border-gray-200 bg-gray-50">

                                        <img
                                            src="{{ asset('storage/'.$image->image_path) }}"
                                            alt="Product image"
                                            class="h-32 w-full object-cover"
                                        >

                                        <label class="absolute inset-x-0 bottom-0 flex cursor-pointer items-center justify-center gap-2 bg-black/70 px-2 py-2 text-xs font-semibold text-white opacity-0 transition group-hover:opacity-100">
                                            <input
                                                type="checkbox"
                                                name="remove_images[]"
                                                value="{{ $image->id }}"
                                                class="h-4 w-4 rounded border-white text-red-600"
                                            >
                                            Remove image
                                        </label>

                                    </div>
                                @empty
                                    <div class="col-span-full rounded-xl border border-dashed border-gray-300 p-8 text-center">
                                        <i class="fa-regular fa-image text-3xl text-gray-300"></i>
                                        <p class="mt-2 text-sm text-gray-500">No existing images.</p>
                                    </div>
                                @endforelse

                            </div>

                            <div class="mt-7">
                                <label class="mb-3 block text-sm font-semibold text-gray-700">
                                    Upload additional images
                                </label>

                                <label for="images"
                                       class="flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 px-6 py-9 text-center transition hover:border-emerald-400 hover:bg-emerald-50/40">

                                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                                        <i class="fa-solid fa-cloud-arrow-up text-xl"></i>
                                    </span>

                                    <span class="mt-4 text-sm font-semibold text-gray-800">
                                        Click to upload images
                                    </span>

                                    <span class="mt-1 text-xs text-gray-500">
                                        PNG, JPG or WEBP. Select multiple images.
                                    </span>

                                    <input
                                        type="file"
                                        name="images[]"
                                        id="images"
                                        multiple
                                        accept="image/jpeg,image/png,image/webp"
                                        class="sr-only"
                                    >
                                </label>

                                <div id="imagePreview" class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-4"></div>

                                @error('images')
                                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                @enderror

                                @error('images.*')
                                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </section>

                </div>

                {{-- Sidebar --}}
                <aside class="space-y-6">

                    {{-- Listing status --}}
                    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                        <h3 class="font-bold text-[#1C1917]">Listing status</h3>

                        <div class="mt-4 flex items-center gap-3">
                            @php
                                $statusStyles = [
                                    'published' => 'bg-emerald-100 text-emerald-800',
                                    'pending' => 'bg-amber-100 text-amber-800',
                                    'rejected' => 'bg-red-100 text-red-800',
                                    'draft' => 'bg-gray-100 text-gray-700',
                                ];

                                $status = $product->status;
                            @endphp

                            <span class="rounded-full px-3 py-1.5 text-xs font-bold {{ $statusStyles[$status] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ ucfirst($status) }}
                            </span>
                        </div>

                        @if($product->status === 'rejected' && $product->rejection_reason)
                            <div class="mt-4 rounded-xl bg-red-50 p-4">
                                <p class="text-xs font-bold text-red-800">Reason for rejection</p>
                                <p class="mt-1 text-sm leading-6 text-red-700">
                                    {{ $product->rejection_reason }}
                                </p>
                            </div>
                        @endif

                        <p class="mt-4 text-xs leading-5 text-gray-500">
                            Changes to your listing may require review before they are published.
                        </p>
                    </div>

                    {{-- Product performance --}}
                    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                        <h3 class="font-bold text-[#1C1917]">Product performance</h3>

                        <div class="mt-5 grid grid-cols-2 gap-3">
                            <div class="rounded-xl bg-gray-50 p-4">
                                <i class="fa-solid fa-eye text-emerald-700"></i>
                                <p class="mt-2 text-xl font-bold text-gray-900">
                                    {{ number_format($product->views_count ?? 0) }}
                                </p>
                                <p class="text-xs text-gray-500">Views</p>
                            </div>

                            <div class="rounded-xl bg-gray-50 p-4">
                                <i class="fa-solid fa-calendar text-amber-600"></i>
                                <p class="mt-2 text-sm font-bold text-gray-900">
                                    {{ $product->created_at->format('d M Y') }}
                                </p>
                                <p class="text-xs text-gray-500">Date added</p>
                            </div>
                        </div>
                    </div>

                    {{-- Tips --}}
                    <div class="rounded-2xl bg-emerald-900 p-6 text-white">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 text-amber-300">
                            <i class="fa-solid fa-lightbulb text-lg"></i>
                        </div>

                        <h3 class="mt-4 font-bold">Tips for a better listing</h3>

                        <ul class="mt-4 space-y-3 text-xs leading-5 text-emerald-100">
                            <li class="flex gap-2">
                                <i class="fa-solid fa-check mt-0.5 text-amber-300"></i>
                                Use a clear and descriptive product title.
                            </li>
                            <li class="flex gap-2">
                                <i class="fa-solid fa-check mt-0.5 text-amber-300"></i>
                                Upload clear, genuine product photos.
                            </li>
                            <li class="flex gap-2">
                                <i class="fa-solid fa-check mt-0.5 text-amber-300"></i>
                                Include accurate product specifications.
                            </li>
                            <li class="flex gap-2">
                                <i class="fa-solid fa-check mt-0.5 text-amber-300"></i>
                                Keep your price and location up to date.
                            </li>
                        </ul>
                    </div>

                    {{-- Actions --}}
                    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                        <button
                            type="submit"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-emerald-800 focus:ring-4 focus:ring-emerald-500/20"
                        >
                            <i class="fa-solid fa-floppy-disk"></i>
                            Save Changes
                        </button>

                        <a href="{{ route('seller.products.index') }}"
                           class="mt-3 flex w-full items-center justify-center gap-2 rounded-xl border border-gray-200 px-5 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                            Cancel
                        </a>

                        <p class="mt-4 text-center text-xs leading-5 text-gray-400">
                            Review your changes before saving.
                        </p>
                    </div>

                </aside>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Price field visibility
    const priceFields = document.getElementById('priceFields');
    const priceInput = document.getElementById('price');
    const pricingOptions = document.querySelectorAll('input[name="price_type"]');

    function updatePriceFields() {
        const selected = document.querySelector('input[name="price_type"]:checked');
        const priceType = selected ? selected.value : 'fixed';
        const requiresPrice = ['fixed', 'negotiable'].includes(priceType);

        priceFields.classList.toggle('hidden', !requiresPrice);
        priceInput.required = requiresPrice;
    }

    pricingOptions.forEach(option => {
        option.addEventListener('change', updatePriceFields);
    });

    updatePriceFields();

    // Image previews
    const imageInput = document.getElementById('images');
    const previewContainer = document.getElementById('imagePreview');

    imageInput.addEventListener('change', function () {
        previewContainer.innerHTML = '';

        Array.from(this.files).forEach(file => {
            if (!file.type.startsWith('image/')) return;

            const reader = new FileReader();

            reader.onload = function (event) {
                const wrapper = document.createElement('div');
                wrapper.className = 'overflow-hidden rounded-xl border border-gray-200';

                const img = document.createElement('img');
                img.src = event.target.result;
                img.alt = 'Selected product image';
                img.className = 'h-28 w-full object-cover';

                wrapper.appendChild(img);
                previewContainer.appendChild(wrapper);
            };

            reader.readAsDataURL(file);
        });
    });

    // Highlight selected pricing option
    function highlightPricing() {
        document.querySelectorAll('.pricing-option').forEach(label => {
            const radio = label.querySelector('input[type="radio"]');

            label.classList.toggle(
                'border-emerald-500',
                radio.checked
            );

            label.classList.toggle(
                'bg-emerald-50/50',
                radio.checked
            );
        });
    }

    pricingOptions.forEach(option => {
        option.addEventListener('change', highlightPricing);
    });

    highlightPricing();
});
</script>
@endsection
