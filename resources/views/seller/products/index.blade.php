
@extends('layouts.seller')

@section('title', 'My Products')
@section('page-heading', 'My Products')

@section('content')

<div class="space-y-6">

    {{-- Page heading --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">My Products</h2>
            <p class="text-sm text-gray-500 mt-1">
                Manage your marketplace listings.
            </p>
        </div>

        <a href="{{ route('seller.products.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-emerald-700 text-white font-semibold hover:bg-emerald-800 transition">
            <i class="fas fa-plus"></i>
            Add New Product
        </a>
    </div>

    {{-- Statistics --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

        @php
            $statCards = [
                [
                    'label' => 'Total Products',
                    'value' => $stats['total'],
                    'icon' => 'fa-box',
                    'color' => 'gray'
                ],
                [
                    'label' => 'Published',
                    'value' => $stats['published'],
                    'icon' => 'fa-check-circle',
                    'color' => 'green'
                ],
                [
                    'label' => 'Pending Review',
                    'value' => $stats['pending'],
                    'icon' => 'fa-clock',
                    'color' => 'amber'
                ],
                
            ];
        @endphp

        @foreach($statCards as $card)
            <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">{{ $card['label'] }}</p>
                        <h3 class="text-2xl font-bold text-gray-900 mt-2">
                            {{ number_format($card['value']) }}
                        </h3>
                    </div>

                    @if($card['color'] === 'green')
                        <div class="w-11 h-11 rounded-xl bg-green-50 text-green-600 flex items-center justify-center">
                    @elseif($card['color'] === 'amber')
                        <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    @elseif($card['color'] === 'red')
                        <div class="w-11 h-11 rounded-xl bg-red-50 text-red-600 flex items-center justify-center">
                    @else
                        <div class="w-11 h-11 rounded-xl bg-gray-100 text-gray-600 flex items-center justify-center">
                    @endif
                        <i class="fas {{ $card['icon'] }} text-lg"></i>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Search and filters --}}
    <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
        <form action="{{ route('seller.products.index') }}"
              method="GET"
              class="grid grid-cols-1 md:grid-cols-4 gap-3">

            <div class="md:col-span-2 relative">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search products..."
                       class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100 outline-none">
            </div>

            <select name="category"
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-emerald-600 outline-none">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <select name="status"
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-emerald-600 outline-none">
                <option value="">All Statuses</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>
                    Pending
                </option>
                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>
                    Published
                </option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>
                    Rejected
                </option>
            </select>

            <div class="md:col-span-4 flex flex-wrap gap-2">
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-gray-900 text-white font-medium hover:bg-gray-800">
                    <i class="fas fa-filter mr-2"></i>Apply Filters
                </button>

                <a href="{{ route('seller.products.index') }}"
                   class="px-5 py-2.5 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50">
                    Clear Filters
                </a>
            </div>
        </form>
    </div>

    {{-- Products table --}}
    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-900">Your Listings</h3>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $products->total() }} products found
                </p>
            </div>
        </div>

        @if($products->count())
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-5 py-4 font-semibold">Product</th>
                            <th class="px-5 py-4 font-semibold">Category</th>
                            <th class="px-5 py-4 font-semibold">Price</th>
                            <th class="px-5 py-4 font-semibold">Status</th>
                            <th class="px-5 py-4 font-semibold">Views</th>
                            <th class="px-5 py-4 font-semibold">Date Added</th>
                            <th class="px-5 py-4 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @foreach($products as $product)
                            @php
                                $statusStyles = [
                                    'published' => 'bg-green-50 text-green-700',
                                    'pending' => 'bg-amber-50 text-amber-700',
                                    'rejected' => 'bg-red-50 text-red-700',
                                    'draft' => 'bg-gray-100 text-gray-600',
                                ];

                                $statusClass = $statusStyles[$product->status]
                                    ?? 'bg-gray-100 text-gray-600';
                            @endphp

                            <tr class="hover:bg-gray-50 transition">

                                {{-- Product details --}}
                                <td class="px-5 py-4 min-w-[260px]">
                                    <div class="flex items-center gap-3">
                                        <div class="w-16 h-16 rounded-xl bg-gray-100 overflow-hidden flex-shrink-0">
                                            @if($product->primaryImage)
                                                <img
                                                    src="{{ \Illuminate\Support\Facades\Storage::disk($product->primaryImage->disk ?: 'public')->url($product->primaryImage->image_path) }}"
                                                    alt="{{ $product->title }}"
                                                    class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                    <i class="fas fa-image text-xl"></i>
                                                </div>
                                            @endif
                                        </div>

                                        <div>
                                            <a href="{{ route('seller.products.show', $product) }}"
                                               class="font-semibold text-gray-900 hover:text-emerald-700">
                                                {{ $product->title }}
                                            </a>

                                            <p class="text-xs text-gray-500 mt-1">
                                                {{ $product->county ?? 'Location not set' }}
                                                @if($product->town)
                                                    · {{ $product->town }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-sm text-gray-600">
                                    {{ $product->category?->name ?? 'Uncategorized' }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="font-semibold text-gray-900">
                                        {{ $product->currency ?? 'KES' }}
                                        {{ number_format((float) $product->price, 2) }}
                                    </span>

                                    @if($product->price_type)
                                        <p class="text-xs text-gray-400 mt-1">
                                            {{ ucfirst(str_replace('_', ' ', $product->price_type)) }}
                                        </p>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $statusClass }}">
                                        {{ ucfirst($product->status) }}
                                    </span>

                                    @if($product->status === 'rejected' && $product->rejection_reason)
                                        <p class="text-xs text-red-600 mt-1 max-w-[180px]">
                                            {{ $product->rejection_reason }}
                                        </p>
                                    @endif
                                </td>

                                <td class="px-5 py-4 text-sm text-gray-600">
                                    <i class="far fa-eye mr-1 text-gray-400"></i>
                                    {{ number_format($product->views_count ?? 0) }}
                                </td>

                                <td class="px-5 py-4 text-sm text-gray-500 whitespace-nowrap">
                                    {{ $product->created_at?->format('d M Y') }}
                                </td>

                                {{-- Actions --}}
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">

                                        <a href="{{ route('seller.products.show', $product) }}"
                                           title="View product"
                                           class="w-9 h-9 rounded-lg border border-gray-200 flex items-center justify-center text-gray-500 hover:bg-gray-100">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <a href="{{ route('seller.products.edit', $product) }}"
                                           title="Edit product"
                                           class="w-9 h-9 rounded-lg border border-emerald-200 flex items-center justify-center text-emerald-700 hover:bg-emerald-50">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('seller.products.destroy', $product) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this product?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    title="Delete product"
                                                    class="w-9 h-9 rounded-lg border border-red-200 flex items-center justify-center text-red-600 hover:bg-red-50">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="px-5 py-4 border-t border-gray-100">
                {{ $products->links() }}
            </div>

        @else
            {{-- Empty state --}}
            <div class="py-16 px-6 text-center">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                    <i class="fas fa-box-open text-2xl"></i>
                </div>

                <h3 class="mt-5 text-lg font-bold text-gray-900">
                    No products found
                </h3>

                <p class="text-sm text-gray-500 mt-2 max-w-md mx-auto">
                    You haven't added any products yet, or no products match your filters.
                </p>

                <a href="{{ route('seller.products.create') }}"
                   class="inline-flex items-center gap-2 mt-6 px-5 py-3 rounded-xl bg-emerald-700 text-white font-semibold hover:bg-emerald-800">
                    <i class="fas fa-plus"></i>
                    Add Your First Product
                </a>
            </div>
        @endif
    </div>

</div>

@endsection
