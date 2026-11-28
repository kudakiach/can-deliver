
@extends('layouts.seller')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">
            Welcome back, {{ auth()->user()->name }}
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Here's an overview of your marketplace activity.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        @php
            $cards = [
                ['label' => 'Total Products', 'value' => \App\Models\Product::where('user_id', auth()->id())->count(), 'icon' => 'fa-box', 'color' => 'emerald'],
                ['label' => 'Published', 'value' => \App\Models\Product::where('user_id', auth()->id())->where('status', 'published')->count(), 'icon' => 'fa-circle-check', 'color' => 'blue'],
                ['label' => 'Pending Review', 'value' => \App\Models\Product::where('user_id', auth()->id())->where('status', 'pending')->count(), 'icon' => 'fa-clock', 'color' => 'amber'],
                ['label' => 'Total Views', 'value' => \App\Models\Product::where('user_id', auth()->id())->sum('views_count'), 'icon' => 'fa-eye', 'color' => 'purple'],
            ];
        @endphp

        @foreach($cards as $card)
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">{{ $card['label'] }}</p>
                        <h3 class="mt-2 text-2xl font-bold text-gray-900">
                            {{ number_format($card['value']) }}
                        </h3>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl
                                bg-{{ $card['color'] }}-50 text-{{ $card['color'] }}-700">
                        <i class="fa-solid {{ $card['icon'] }} text-lg"></i>
                    </div>
                </div>
            </div>
        @endforeach

    </div>

    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="font-bold text-gray-900">Start selling today</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Add your first product or manage your existing listings.
                </p>
            </div>

            <a href="{{ route('seller.products.create') }}"
               class="inline-flex items-center justify-center rounded-xl bg-emerald-700
                      px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-800">
                <i class="fa-solid fa-plus mr-2"></i>
                Add Product
            </a>
        </div>
    </div>

</div>
@endsection
