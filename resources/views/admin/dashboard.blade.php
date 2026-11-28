
@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Overview')

@section('content')

@php
    $cards = [
        [
            'title' => 'Total Users',
            'value' => $stats['users'] ?? 0,
            'description' => 'Registered accounts',
            'icon' => '♙',
            'icon_bg' => 'bg-emerald-50',
            'icon_color' => 'text-primary',
        ],
        [
            'title' => 'Total Sellers',
            'value' => $stats['sellers'] ?? 0,
            'description' => 'Registered sellers',
            'icon' => '⌂',
            'icon_bg' => 'bg-amber-50',
            'icon_color' => 'text-amber-600',
        ],
        [
            'title' => 'Total Listings',
            'value' => $stats['products'] ?? 0,
            'description' => 'All product listings',
            'icon' => '▣',
            'icon_bg' => 'bg-blue-50',
            'icon_color' => 'text-blue-600',
        ],
        [
            'title' => 'Pending Approval',
            'value' => $stats['pending'] ?? 0,
            'description' => 'Awaiting moderation',
            'icon' => '◷',
            'icon_bg' => 'bg-orange-50',
            'icon_color' => 'text-orange-600',
        ],
    ];

    $secondaryStats = [
        [
            'title' => 'Published Listings',
            'value' => $stats['published'] ?? 0,
            'color' => 'text-primary',
        ],
        [
            'title' => 'Rejected Listings',
            'value' => $stats['rejected'] ?? 0,
            'color' => 'text-red-600',
        ],
        [
            'title' => 'Active Advertisements',
            'value' => $stats['active_ads'] ?? 0,
            'color' => 'text-amber-600',
        ],
        [
            'title' => 'Pending Reports',
            'value' => $stats['reports'] ?? 0,
            'color' => 'text-blue-600',
        ],
    ];

    $statusStyles = [
        'published' => 'bg-emerald-50 text-emerald-700',
        'pending' => 'bg-amber-50 text-amber-700',
        'rejected' => 'bg-red-50 text-red-700',
        'suspended' => 'bg-stone-100 text-stone-600',
    ];
@endphp

<div class="space-y-7">

    {{-- Welcome header --}}
    <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-2xl font-bold text-ink">
                Welcome back, {{ auth()->user()->name }}
            </h2>

            <p class="text-sm text-stone-500 mt-1">
                Here's what's happening in your CanDeliver.
            </p>
        </div>

        <div class="flex items-center gap-2 text-sm text-stone-500 bg-white border border-stone-200 rounded-lg px-4 py-2 w-fit">
            <span>▦</span>
            {{ now()->format('l, d M Y') }}
        </div>
    </section>


    {{-- Primary statistics --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

        @foreach($cards as $card)
            <div class="bg-white rounded-xl border border-stone-200 p-5 shadow-sm hover:shadow-md transition">

                <div class="flex items-start justify-between gap-3">

                    <div>
                        <p class="text-sm font-medium text-stone-500">
                            {{ $card['title'] }}
                        </p>

                        <h3 class="text-3xl font-bold text-ink mt-3">
                            {{ number_format($card['value']) }}
                        </h3>

                        <p class="text-xs text-stone-400 mt-2">
                            {{ $card['description'] }}
                        </p>
                    </div>

                    <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl {{ $card['icon_bg'] }} {{ $card['icon_color'] }}">
                        {{ $card['icon'] }}
                    </div>

                </div>
            </div>
        @endforeach

    </section>


    {{-- Secondary statistics --}}
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">

        @foreach($secondaryStats as $item)
            <div class="bg-white border border-stone-200 rounded-xl p-4 shadow-sm">

                <p class="text-xs sm:text-sm text-stone-500">
                    {{ $item['title'] }}
                </p>

                <h3 class="text-2xl font-bold mt-2 {{ $item['color'] }}">
                    {{ number_format($item['value']) }}
                </h3>

            </div>
        @endforeach

    </section>


    {{-- Charts --}}
    <section class="grid grid-cols-1 xl:grid-cols-3 gap-5">

        {{-- Activity chart --}}
        <div class="xl:col-span-2 bg-white border border-stone-200 rounded-xl shadow-sm">

            <div class="px-5 py-4 border-b border-stone-100">
                <h3 class="font-bold text-ink">
                    CanDeliver Activity
                </h3>

                <p class="text-xs text-stone-500 mt-1">
                    Product listings and user registrations
                </p>
            </div>

            <div class="p-5">
                <div class="relative h-72">
                    <canvas id="activityChart"></canvas>
                </div>
            </div>

        </div>


        {{-- Product status chart --}}
        <div class="bg-white border border-stone-200 rounded-xl shadow-sm">

            <div class="px-5 py-4 border-b border-stone-100">
                <h3 class="font-bold text-ink">
                    Product Status
                </h3>

                <p class="text-xs text-stone-500 mt-1">
                    Distribution of CanDeliver listings
                </p>
            </div>

            <div class="p-5">
                <div class="relative h-72">
                    <canvas id="productChart"></canvas>
                </div>
            </div>

        </div>

    </section>


    {{-- Recent products --}}
    <section class="bg-white border border-stone-200 rounded-xl shadow-sm overflow-hidden">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-5 py-4 border-b border-stone-100">

            <div>
                <h3 class="font-bold text-ink">
                    Recent Listings
                </h3>

                <p class="text-xs text-stone-500 mt-1">
                    Recently submitted CanDeliver listings
                </p>
            </div>

            <a href="{{ route('admin.products.index') }}"
               class="text-sm font-semibold text-primary hover:text-emerald-800">
                View all listings →
            </a>

        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-stone-50 text-stone-500 text-xs uppercase tracking-wide">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Product</th>
                        <th class="px-5 py-4 font-semibold">Seller</th>
                        <th class="px-5 py-4 font-semibold">Price</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 font-semibold">Date Added</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-stone-100">

                    @forelse($recentProducts as $product)

                        @php
                            $status = strtolower($product->status ?? 'pending');
                        @endphp

                        <tr class="hover:bg-stone-50 transition">

                            <td class="px-5 py-4">
                                <div class="font-semibold text-ink">
                                    {{ $product->name }}
                                </div>

                                <div class="text-xs text-stone-400 mt-1">
                                    ID: {{ $product->id }}
                                </div>
                            </td>

                            <td class="px-5 py-4 text-stone-600">
                                {{ $product->user->name ?? 'Unknown Seller' }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-ink whitespace-nowrap">
                                {{ number_format($product->price, 2) }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusStyles[$status] ?? 'bg-stone-100 text-stone-600' }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-stone-500 whitespace-nowrap">
                                {{ $product->created_at?->format('d M Y') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center">
                                <p class="font-medium text-stone-500">
                                    No listings found.
                                </p>
                                <p class="text-xs text-stone-400 mt-1">
                                    New product submissions will appear here.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

    </section>


    {{-- Recent users --}}
    <section class="bg-white border border-stone-200 rounded-xl shadow-sm overflow-hidden">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-5 py-4 border-b border-stone-100">

            <div>
                <h3 class="font-bold text-ink">
                    Recently Registered Users
                </h3>

                <p class="text-xs text-stone-500 mt-1">
                    Latest CanDeliver registrations
                </p>
            </div>

            <a href="{{ route('admin.users.index') }}"
               class="text-sm font-semibold text-primary hover:text-emerald-800">
                View all users →
            </a>

        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-stone-50 text-stone-500 text-xs uppercase tracking-wide">
                    <tr>
                        <th class="px-5 py-4 font-semibold">User</th>
                        <th class="px-5 py-4 font-semibold">Email</th>
                        <th class="px-5 py-4 font-semibold">Role</th>
                        <th class="px-5 py-4 font-semibold">Registered</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-stone-100">

                    @forelse($recentUsers as $user)

                        @php
                            $role = $user->getRoleNames()->first() ?? 'customer';

                            $roleStyles = [
                                'admin' => 'bg-purple-50 text-purple-700',
                                'seller' => 'bg-emerald-50 text-emerald-700',
                                'customer' => 'bg-blue-50 text-blue-700',
                            ];
                        @endphp

                        <tr class="hover:bg-stone-50 transition">

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">

                                    <div class="w-9 h-9 rounded-full bg-soft text-primary flex items-center justify-center font-bold shrink-0">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>

                                    <span class="font-semibold text-ink">
                                        {{ $user->name }}
                                    </span>

                                </div>
                            </td>

                            <td class="px-5 py-4 text-stone-500">
                                {{ $user->email }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold {{ $roleStyles[$role] ?? 'bg-stone-100 text-stone-600' }}">
                                    {{ ucfirst($role) }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-stone-500 whitespace-nowrap">
                                {{ $user->created_at?->format('d M Y') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="px-5 py-10 text-center text-stone-500">
                                No registered users found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

    </section>

</div>

@endsection


{{-- Page-specific JavaScript --}}
@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const primaryColor = '#047857';
        const accentColor = '#F59E0B';

        // CanDeliver activity chart
        const activityCanvas = document.getElementById('activityChart');

        if (activityCanvas) {
            new Chart(activityCanvas, {
                type: 'line',

                data: {
                    labels: @json($activityLabels ?? []),

                    datasets: [
                        {
                            label: 'Product Listings',
                            data: @json($productActivity ?? []),
                            borderColor: primaryColor,
                            backgroundColor: 'rgba(4, 120, 87, 0.10)',
                            fill: true,
                            tension: 0.4,
                            pointRadius: 3,
                            pointHoverRadius: 5
                        },
                        {
                            label: 'User Registrations',
                            data: @json($userActivity ?? []),
                            borderColor: accentColor,
                            backgroundColor: 'rgba(245, 158, 11, 0.10)',
                            fill: true,
                            tension: 0.4,
                            pointRadius: 3,
                            pointHoverRadius: 5
                        }
                    ]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 20
                            }
                        }
                    },

                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            },
                            grid: {
                                color: '#F5F5F4'
                            }
                        },

                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }


        // Product status chart
        const productCanvas = document.getElementById('productChart');

        if (productCanvas) {
            new Chart(productCanvas, {
                type: 'doughnut',

                data: {
                    labels: ['Published', 'Pending', 'Rejected', 'Suspended'],

                    datasets: [{
                        data: [
                            {{ $stats['published'] ?? 0 }},
                            {{ $stats['pending'] ?? 0 }},
                            {{ $stats['rejected'] ?? 0 }},
                            {{ $stats['suspended'] ?? 0 }}
                        ],

                        backgroundColor: [
                            '#047857',
                            '#F59E0B',
                            '#DC2626',
                            '#A8A29E'
                        ],

                        borderWidth: 0,
                        hoverOffset: 6
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',

                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 18
                            }
                        }
                    }
                }
            });
        }

    });
</script>

@endpush
