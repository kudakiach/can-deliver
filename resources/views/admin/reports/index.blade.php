
@extends('layouts.admin')

@section('content')

<div class="p-6">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Reports Management
            </h1>
            <p class="text-gray-500">
                Review suspicious products and sellers.
            </p>
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" class="flex flex-wrap gap-3 mb-6">

        <select name="status" class="border rounded-lg p-2">
            <option value="">All statuses</option>
            <option value="pending" @selected(request('status') === 'pending')>
                Pending
            </option>
            <option value="under_review" @selected(request('status') === 'under_review')>
                Under Review
            </option>
            <option value="resolved" @selected(request('status') === 'resolved')>
                Resolved
            </option>
            <option value="dismissed" @selected(request('status') === 'dismissed')>
                Dismissed
            </option>
        </select>

        <select name="type" class="border rounded-lg p-2">
            <option value="">All report types</option>
            <option value="product" @selected(request('type') === 'product')>
                Products
            </option>
            <option value="seller" @selected(request('type') === 'seller')>
                Sellers
            </option>
        </select>

        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Search reports..."
               class="border rounded-lg p-2">

        <button class="bg-amber-500 text-white px-5 py-2 rounded-lg">
            Filter
        </button>

    </form>

    {{-- Reports table --}}
    <div class="bg-white rounded-xl shadow-sm overflow-x-auto">

        <table class="w-full text-sm text-left">

            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">Type</th>
                    <th class="p-4">Reason</th>
                    <th class="p-4">Reporter</th>
                    <th class="p-4">Reported Seller</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Date</th>
                    <th class="p-4">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y">

                @forelse($reports as $report)

                    <tr class="hover:bg-gray-50">

                        <td class="p-4">#{{ $report->id }}</td>

                        <td class="p-4 capitalize">
                            {{ $report->report_type }}
                        </td>

                        <td class="p-4">
                            {{ $report->reason }}
                        </td>

                        <td class="p-4">
                            {{ $report->reporter?->name ?? 'Deleted user' }}
                        </td>

                        <td class="p-4">
                            {{ $report->reportedUser?->name ?? 'Deleted user' }}
                        </td>

                        <td class="p-4">
                            @php
                                $colors = [
                                    'pending' => 'bg-yellow-100 text-yellow-700',
                                    'under_review' => 'bg-blue-100 text-blue-700',
                                    'resolved' => 'bg-green-100 text-green-700',
                                    'dismissed' => 'bg-gray-100 text-gray-600',
                                ];
                            @endphp

                            <span class="px-3 py-1 rounded-full text-xs {{ $colors[$report->status] ?? 'bg-gray-100' }}">
                                {{ str_replace('_', ' ', ucfirst($report->status)) }}
                            </span>
                        </td>

                        <td class="p-4">
                            {{ $report->created_at->format('d M Y') }}
                        </td>

                        <td class="p-4">
                            <a href="{{ route('admin.reports.show', $report) }}"
                               class="text-emerald-600 font-semibold hover:underline">
                                View
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="p-8 text-center text-gray-500">
                            No reports found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        <div class="p-4">
            {{ $reports->links() }}
        </div>

    </div>

</div>

@endsection
