@extends('layouts.admin')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')

@section('content')


<div class="min-h-screen bg-gray-50 px-4 py-6 sm:px-6 lg:px-8">
<a href="{{ route('admin.users.create') }}"
   class="inline-flex items-center gap-2 bg-primary
          text-white px-5 py-3 rounded-lg text-sm
          font-semibold hover:bg-emerald-800">

    <span class="text-lg">+</span>
    Create User

</a>
    {{-- Page Header --}}
    <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                User Management
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Manage customers, sellers and administrators on your marketplace.
            </p>
        </div>

        <div>
            <a href="#"
               class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2.5
                      text-sm font-semibold text-white shadow-sm transition
                      hover:bg-indigo-700">
                + Add User
            </a>
        </div>
    </div>

    {{-- Statistics --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Total Users</p>
            <h2 class="mt-2 text-3xl font-bold text-gray-900">
                {{ $users->total() }}
            </h2>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Customers</p>
            <h2 class="mt-2 text-3xl font-bold text-blue-600">
                {{ \App\Models\User::role('customer')->count() }}
            </h2>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Sellers</p>
            <h2 class="mt-2 text-3xl font-bold text-green-600">
                {{ \App\Models\User::role('seller')->count() }}
            </h2>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Administrators</p>
            <h2 class="mt-2 text-3xl font-bold text-purple-600">
                {{ \App\Models\User::role('admin')->count() }}
            </h2>
        </div>

    </div>

    {{-- Users Table --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        {{-- Search and Filters --}}
        <div class="flex flex-col gap-4 border-b border-gray-200 p-5 md:flex-row md:items-center md:justify-between">

            <div>
                <h2 class="text-lg font-semibold text-gray-900">
                    All Users
                </h2>
                <p class="text-sm text-gray-500">
                    View and manage registered platform users.
                </p>
            </div>

            <form method="GET" action="{{ route('admin.users.index') }}"
                  class="flex flex-col gap-2 sm:flex-row">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search users..."
                    class="w-full rounded-lg border border-gray-300 px-4 py-2
                           text-sm outline-none focus:border-indigo-500
                           focus:ring-2 focus:ring-indigo-100 sm:w-64"
                >

                <select
                    name="role"
                    class="rounded-lg border border-gray-300 bg-white px-3 py-2
                           text-sm outline-none focus:border-indigo-500"
                >
                    <option value="">All Roles</option>
                    <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                    <option value="seller" @selected(request('role') === 'seller')>Seller</option>
                    <option value="customer" @selected(request('role') === 'customer')>Customer</option>
                </select>

                <button type="submit"
                        class="rounded-lg bg-gray-900 px-4 py-2 text-sm
                               font-medium text-white hover:bg-gray-700">
                    Filter
                </button>
            </form>
        </div>

        {{-- Responsive Table --}}
        <div class="overflow-x-auto">
        <table class="w-full min-w-[950px] text-left text-sm">

            <thead class="bg-stone-50 border-y border-stone-200">
                <tr class="text-xs uppercase tracking-wider text-stone-500">
                    <th class="px-6 py-4 font-semibold">User</th>
                    <th class="px-6 py-4 font-semibold">Role</th>
                    <th class="px-6 py-4 font-semibold">Registered</th>
                    <th class="px-6 py-4 font-semibold">Status</th>
                    <th class="px-6 py-4 font-semibold">Email</th>
                    <th class="px-6 py-4 text-right font-semibold">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-stone-100">

                @forelse($users as $user)

                    @php
                        $role = $user->getRoleNames()->first() ?? 'No role';
                        $status = strtolower($user->status ?? 'active');

                        $roleClasses = [
                            'admin' => 'bg-purple-50 text-purple-700',
                            'seller' => 'bg-emerald-50 text-emerald-700',
                            'customer' => 'bg-blue-50 text-blue-700',
                            'customer' => 'bg-blue-50 text-blue-700',
                        ];

                        $statusClasses = [
                            'active' => 'bg-emerald-50 text-emerald-700',
                            'suspended' => 'bg-amber-50 text-amber-700',
                            'rejected' => 'bg-red-50 text-red-700',
                        ];
                    @endphp

                    <tr class="hover:bg-stone-50/70 transition">

                        {{-- User details --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">

                                <div class="w-11 h-11 shrink-0 rounded-full
                                            bg-soft text-primary flex items-center
                                            justify-center font-bold uppercase">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>

                                <div class="min-w-0">
                                    <p class="font-semibold text-ink truncate">
                                        {{ $user->name }}
                                    </p>

                                    <p class="text-xs text-stone-500 truncate">
                                        {{ $user->email }}
                                    </p>

                                    @if($user->phone_number)
                                        <p class="text-xs text-stone-400 mt-1">
                                            {{ $user->phone_number }}
                                        </p>
                                    @endif
                                </div>

                            </div>
                        </td>

                        {{-- Role --}}
                        <td class="px-6 py-4">
                            <span class="inline-flex rounded-full px-3 py-1
                                         text-xs font-semibold
                                         {{ $roleClasses[$role] ?? 'bg-stone-100 text-stone-600' }}">
                                {{ ucfirst($role) }}
                            </span>
                        </td>

                        {{-- Registration date --}}
                        <td class="px-6 py-4 text-stone-600 whitespace-nowrap">
                            {{ $user->created_at?->format('d M Y') ?? 'N/A' }}
                        </td>

                        {{-- Account status --}}
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-2 rounded-full
                                         px-3 py-1 text-xs font-semibold
                                         {{ $statusClasses[$status] ?? 'bg-stone-100 text-stone-600' }}">

                                <span class="w-1.5 h-1.5 rounded-full
                                    {{ $status === 'active' ? 'bg-emerald-500' :
                                       ($status === 'suspended' ? 'bg-amber-500' : 'bg-red-500') }}">
                                </span>

                                {{ ucfirst($status) }}
                            </span>
                        </td>

                        {{-- Email verification --}}
                        <td class="px-6 py-4">
                            @if($user->email_verified_at)

                                <span class="inline-flex items-center gap-1.5
                                             rounded-full bg-emerald-50
                                             text-emerald-700 px-3 py-1
                                             text-xs font-semibold">
                                    <span>✓</span> Verified
                                </span>

                            @else

                                <div class="flex flex-col items-start gap-2">
                                    <span class="inline-flex rounded-full
                                                 bg-amber-50 text-amber-700
                                                 px-3 py-1 text-xs font-semibold">
                                        Unverified
                                    </span>
<form
    action="{{ route('admin.users.verify-email', $user->id) }}"
    method="POST"
    onsubmit="return confirm('Manually verify this email address?')"
>
    @csrf
    @method('PATCH')

    <button type="submit"
        class="text-xs font-semibold text-primary hover:underline">
        Verify Email
    </button>
</form>
                                </div>

                            @endif
                        </td>

                        {{-- Actions --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-2">

                                {{-- View and edit --}}
                                <a href="#"
                                   class="px-3 py-2 rounded-lg border border-stone-200
                                          text-stone-600 text-xs font-semibold
                                          hover:bg-stone-100">
                                    View
                                </a>

                                <a href="#"
                                   class="px-3 py-2 rounded-lg border border-stone-200
                                          text-stone-600 text-xs font-semibold
                                          hover:bg-stone-100">
                                    Edit
                                </a>

                                @if(!$user->hasRole('admin') && $user->id !== auth()->id())

                                    {{-- Suspend --}}
                                    @if($status === 'active')
                                        <details class="relative">
                                            <summary class="cursor-pointer list-none
                                                            rounded-lg px-3 py-2
                                                            bg-amber-50 text-amber-700
                                                            text-xs font-semibold hover:bg-amber-100">
                                                Suspend
                                            </summary>

                                            <div class="absolute right-0 top-full mt-2 z-30
                                                        w-72 rounded-xl border border-stone-200
                                                        bg-white p-4 shadow-xl">

                                                <form
                                                    action="{{ route('admin.users.suspend', $user->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Suspend this account?')"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <label class="block text-sm font-semibold text-ink mb-2">
                                                        Suspension reason
                                                    </label>

                                                    <textarea
                                                        name="reason"
                                                        required
                                                        maxlength="2000"
                                                        rows="3"
                                                        placeholder="Explain the reason..."
                                                        class="w-full rounded-lg border border-stone-200 p-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary"
                                                    ></textarea>

                                                    <button type="submit"
                                                            class="mt-3 w-full rounded-lg bg-amber-600
                                                                   py-2.5 text-sm font-semibold text-white hover:bg-amber-700">
                                                        Confirm suspension
                                                    </button>
                                                </form>
                                            </div>
                                        </details>
                                    @endif

                                    {{-- Reject seller --}}
                                    @if($user->hasRole('seller') && $status !== 'rejected')
                                        <details class="relative">
                                            <summary class="cursor-pointer list-none
                                                            rounded-lg px-3 py-2
                                                            bg-red-50 text-red-700
                                                            text-xs font-semibold hover:bg-red-100">
                                                Reject
                                            </summary>

                                            <div class="absolute right-0 top-full mt-2 z-30
                                                        w-72 rounded-xl border border-stone-200
                                                        bg-white p-4 shadow-xl">

                                                <form
                                                    action="{{ route('admin.users.reject', $user->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Reject this seller account?')"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <label class="block text-sm font-semibold text-ink mb-2">
                                                        Rejection reason
                                                    </label>

                                                    <textarea
                                                        name="reason"
                                                        required
                                                        maxlength="2000"
                                                        rows="3"
                                                        placeholder="Explain the reason..."
                                                        class="w-full rounded-lg border border-stone-200 p-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary"
                                                    ></textarea>

                                                    <button type="submit"
                                                            class="mt-3 w-full rounded-lg bg-red-600
                                                                   py-2.5 text-sm font-semibold text-white hover:bg-red-700">
                                                        Confirm rejection
                                                    </button>
                                                </form>
                                            </div>
                                        </details>
                                    @endif

                                    {{-- Reactivate --}}
                                    @if(in_array($status, ['suspended', 'rejected']))
                                        <form
                                            action="{{ route('admin.users.activate', $user->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Reactivate this account?')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="rounded-lg bg-emerald-50
                                                           px-3 py-2 text-xs font-semibold
                                                           text-emerald-700 hover:bg-emerald-100">
                                                Reactivate
                                            </button>
                                        </form>
                                    @endif

                                @endif

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-14 h-14 rounded-full bg-stone-100
                                            flex items-center justify-center mb-3">
                                    <span class="text-2xl">👥</span>
                                </div>

                                <p class="font-semibold text-ink">
                                    No users found
                                </p>

                                <p class="text-sm text-stone-500 mt-1">
                                    Try changing your search or filters.
                                </p>
                            </div>
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>
    </div>

        {{-- Pagination --}}
        <div class="border-t border-gray-200 px-5 py-4">
            {{ $users->links() }}
        </div>

    </div>

</div>

<div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">

    {{-- Chart Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

        <div>
            <h2 class="text-lg font-semibold text-gray-800">
                User Growth Analytics
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Monitor new user registrations and growth trends.
            </p>
        </div>

        <select id="growthPeriod"
            class="border border-gray-300 rounded-lg px-4 py-2 text-sm
                   focus:ring-2 focus:ring-orange-500 focus:outline-none">
            <option value="daily" {{ ($period ?? 'daily') == 'daily' ? 'selected' : '' }}>
                Last 7 Days
            </option>
            <option value="weekly" {{ ($period ?? 'weekly') == 'weekly' ? 'selected' : '' }}>
                Last 8 Weeks
            </option>
            <option value="monthly" {{ ($period ?? 'monthly') == 'monthly' ? 'selected' : '' }}>
                Last 12 Months
            </option>
        </select>

    </div>

    {{-- Statistics --}}
    <div class="grid grid-cols-2 gap-4 mb-6">

        <div class="bg-gray-50 rounded-lg p-4">
            <p class="text-sm text-gray-500">New Registrations</p>
            <h3 class="text-2xl font-bold text-gray-800 mt-1">
                {{ number_format($total) }}
            </h3>
            <p class="text-xs text-gray-400 mt-1">
                Selected period
            </p>
        </div>

        <div class="bg-orange-50 rounded-lg p-4">
            <p class="text-sm text-orange-600">Peak Registrations</p>
            <h3 class="text-2xl font-bold text-orange-700 mt-1">
                {{ number_format(max($data ?: [0])) }}
            </h3>
            <p class="text-xs text-orange-500 mt-1">
                Highest registrations in one interval
            </p>
        </div>

    </div>

    {{-- Chart --}}
    <div class="relative w-full" style="height: 350px;">
        <canvas id="userGrowthChart"></canvas>
    </div>

    {{-- Legend description --}}
    <div class="flex flex-wrap gap-5 mt-5 text-sm text-gray-500">
        <div class="flex items-center gap-2">
            <span class="w-3 h-3 rounded-sm bg-orange-500"></span>
            New Registrations
        </div>

        <div class="flex items-center gap-2">
            <span class="w-3 h-3 rounded-full bg-blue-500"></span>
            Cumulative Growth
        </div>
    </div>

</div>


</div>



{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const labels = @json($labels);
    const registrations = @json($data);

    // Calculate cumulative registrations
    let runningTotal = 0;

    const cumulativeGrowth = registrations.map(value => {
        runningTotal += Number(value);
        return runningTotal;
    });

    const ctx = document.getElementById('userGrowthChart');

    const chart = new Chart(ctx, {

        type: 'bar',

        data: {
            labels: labels,

            datasets: [

                {
                    type: 'bar',
                    label: 'New Registrations',
                    data: registrations,

                    backgroundColor: 'rgba(249, 115, 22, 0.75)',
                    hoverBackgroundColor: '#ea580c',

                    borderRadius: 6,
                    barPercentage: 0.6,
                    categoryPercentage: 0.7,

                    yAxisID: 'y'
                },

                {
                    type: 'line',
                    label: 'Cumulative Growth',
                    data: cumulativeGrowth,

                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.10)',

                    borderWidth: 3,
                    pointRadius: 4,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#3b82f6',

                    tension: 0.4,
                    fill: true,

                    yAxisID: 'y'
                }

            ]
        },

        options: {

            responsive: true,
            maintainAspectRatio: false,

            interaction: {
                intersect: false,
                mode: 'index'
            },

            plugins: {

                legend: {
                    display: false
                },

                tooltip: {
                    backgroundColor: '#1f2937',
                    padding: 12,
                    cornerRadius: 8,

                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' +
                                context.parsed.y.toLocaleString();
                        }
                    }
                }
            },

            scales: {

                x: {
                    grid: {
                        display: false
                    },

                    ticks: {
                        color: '#6b7280'
                    }
                },

                y: {
                    beginAtZero: true,

                    ticks: {
                        precision: 0,
                        color: '#6b7280'
                    },

                    grid: {
                        color: '#f3f4f6'
                    },

                    title: {
                        display: true,
                        text: 'Number of Users'
                    }
                }
            }
        }
    });

    // Change chart period
    document.getElementById('growthPeriod')
        .addEventListener('change', function () {

            const url = new URL(window.location.href);

            url.searchParams.set('period', this.value);

            window.location.href = url.toString();
        });

});
</script>


@endsection

