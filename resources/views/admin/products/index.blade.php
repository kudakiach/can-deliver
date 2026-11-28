@extends('layouts.admin')

@section('content')
<div class="min-h-screen bg-[#FAFAF7] p-4 md:p-8">

    {{-- Page heading --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-[#1C1917]">Product Listings</h1>
            <p class="text-sm text-gray-500 mt-1">
                Review, approve and manage CanDeliver products.
            </p>
        </div>

        <div class="text-sm text-gray-500">
            Total listings: <strong class="text-gray-900">{{ $stats['all'] }}</strong>
        </div>
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="mb-5 rounded-lg bg-green-50 border border-green-200 text-green-800 px-4 py-3">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-5 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-5 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Statistics --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">

        @php
            $statCards = [
                ['label' => 'All Products', 'value' => $stats['all'], 'status' => 'all'],
                ['label' => 'Pending Review', 'value' => $stats['pending'], 'status' => 'pending'],
                ['label' => 'Published', 'value' => $stats['published'], 'status' => 'published'],
                ['label' => 'Rejected', 'value' => $stats['rejected'], 'status' => 'rejected'],
            ];
        @endphp

        @foreach($statCards as $card)
            <a href="{{ route('admin.products.index', ['status' => $card['status']]) }}"
               class="bg-white border rounded-xl p-5 hover:border-emerald-500 transition
               {{ request('status', 'all') === $card['status'] ? 'border-emerald-500 ring-1 ring-emerald-500' : 'border-gray-200' }}">

                <p class="text-sm text-gray-500">{{ $card['label'] }}</p>
                <p class="text-2xl font-bold text-[#1C1917] mt-2">
                    {{ number_format($card['value']) }}
                </p>
            </a>
        @endforeach

    </div>

    {{-- Search and filters --}}
    <div class="bg-white border border-gray-200 rounded-xl p-4 mb-6">
        <form method="GET" action="{{ route('admin.products.index') }}"
              class="flex flex-col md:flex-row gap-3">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search product or seller..."
                class="flex-1 border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-emerald-500 focus:outline-none"
            >

            <select name="status"
                    class="border border-gray-300 rounded-lg px-4 py-2.5">
                <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>
                    All statuses
                </option>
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

            <button type="submit"
                    class="bg-[#047857] text-white px-6 py-2.5 rounded-lg font-medium hover:bg-emerald-800">
                Filter
            </button>

            <a href="{{ route('admin.products.index') }}"
               class="border border-gray-300 px-5 py-2.5 rounded-lg text-center hover:bg-gray-50">
                Reset
            </a>
        </form>
    </div>

    {{-- Product table --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

        <div class="px-5 py-4 border-b border-gray-200">
            <h2 class="font-semibold text-gray-800">CanDeliver Listings</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4">Product</th>
                        <th class="px-5 py-4">Seller</th>
                        <th class="px-5 py-4">Category</th>
                        <th class="px-5 py-4">Price</th>
                        <th class="px-5 py-4">Location</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($products as $product)
                        <tr class="hover:bg-gray-50">

                            {{-- Product --}}
                            <td class="px-5 py-4 min-w-[250px]">
                                <div class="flex items-center gap-3">

                                    @if($product->primaryImage)
                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::disk($product->primaryImage->disk ?: 'public')->url($product->primaryImage->image_path) }}"
                                            alt="{{ $product->title }}"
                                            class="w-14 h-14 rounded-lg object-cover border"
                                        >
                                    @else
                                        <div class="w-14 h-14 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400">
                                            <i class="fas fa-image text-xl"></i>
                                        </div>
                                    @endif

                                    <div>
                                        <p class="font-semibold text-gray-900">
                                            {{ $product->title }}
                                        </p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            Listed {{ $product->created_at?->diffForHumans() }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            {{-- Seller --}}
                            <td class="px-5 py-4">
                                <p class="font-medium text-gray-800">
                                    {{ $product->user?->sellerProfile?->display_name
                                        ?? $product->user?->name
                                        ?? 'Unknown seller' }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ $product->user?->email }}
                                </p>
                            </td>

                            {{-- Category --}}
                            <td class="px-5 py-4 text-gray-600">
                                {{ $product->category?->name ?? 'Uncategorised' }}
                            </td>

                            {{-- Price --}}
                            <td class="px-5 py-4 font-semibold text-gray-900 whitespace-nowrap">
                                {{ $product->currency ?? 'KES' }}
                                {{ number_format((float) $product->price, 2) }}
                            </td>

                            {{-- Location --}}
                            <td class="px-5 py-4 text-gray-600 whitespace-nowrap">
                                {{ collect([$product->town, $product->county])->filter()->implode(', ') ?: 'Not specified' }}
                            </td>

                            {{-- Status --}}
                            <td class="px-5 py-4">
                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-amber-100 text-amber-800',
                                        'published' => 'bg-green-100 text-green-800',
                                        'rejected' => 'bg-red-100 text-red-800',
                                    ];
                                @endphp

                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusClasses[$product->status] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ ucfirst($product->status) }}
                                </span>
                            </td>

                            {{-- Actions --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">

                                    <a href="{{ route('admin.products.show', $product) }}"
                                       class="px-3 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100"
                                       title="Review product">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    @if($product->status === 'pending')

                                        <form method="POST"
                                              action="{{ route('admin.products.approve', $product) }}"
                                              onsubmit="return confirm('Approve and publish this product?')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="px-3 py-2 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700"
                                                    title="Approve product">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>

                                        <button
                                            type="button"
                                            onclick="openRejectModal('{{ route('admin.products.reject', $product) }}', @js($product->title))"
                                            class="px-3 py-2 rounded-lg bg-red-50 text-red-600 hover:bg-red-100"
                                            title="Reject product">
                                            <i class="fas fa-times"></i>
                                        </button>

                                    @endif

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-14 text-center">
                                <div class="text-gray-400 text-4xl mb-3">
                                    <i class="fas fa-box-open"></i>
                                </div>
                                <p class="font-semibold text-gray-700">No products found</p>
                                <p class="text-sm text-gray-500 mt-1">
                                    There are no listings matching your filters.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="px-5 py-4 border-t border-gray-200">
            {{ $products->links() }}
        </div>

    </div>
</div>

{{-- Reject modal --}}
<div id="rejectModal"
     class="hidden fixed inset-0 z-50 bg-black/50 items-center justify-center p-4">

    <div class="bg-white w-full max-w-md rounded-xl p-6">

        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-lg text-gray-900">Reject Product</h3>

            <button type="button" onclick="closeRejectModal()"
                    class="text-gray-400 hover:text-gray-700">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <p class="text-sm text-gray-500 mb-4">
            Provide a reason for rejecting
            <strong id="rejectProductTitle" class="text-gray-800"></strong>.
            The seller can use this feedback to correct the listing.
        </p>

        <form id="rejectForm" method="POST">
            @csrf
            @method('PATCH')

            <label for="rejection_reason"
                   class="block text-sm font-medium text-gray-700 mb-2">
                Rejection reason
            </label>

            <textarea
                id="rejection_reason"
                name="rejection_reason"
                rows="4"
                required
                maxlength="1000"
                placeholder="Explain why this product cannot be published..."
                class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-red-500 focus:outline-none"
            ></textarea>

            <div class="flex justify-end gap-3 mt-5">
                <button type="button" onclick="closeRejectModal()"
                        class="px-4 py-2 border border-gray-300 rounded-lg">
                    Cancel
                </button>

                <button type="submit"
                        class="px-5 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                    Reject Product
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openRejectModal(action, title) {
        const modal = document.getElementById('rejectModal');

        document.getElementById('rejectForm').action = action;
        document.getElementById('rejectProductTitle').textContent = title;
        document.getElementById('rejection_reason').value = '';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeRejectModal() {
        const modal = document.getElementById('rejectModal');

        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection