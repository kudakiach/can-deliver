
@extends('layouts.admin')

@section('content')

<div class="max-w-5xl mx-auto p-6">

    <div class="flex justify-between items-center mb-6">

        <div>
            <h1 class="text-2xl font-bold">
                Report #{{ $report->id }}
            </h1>
            <p class="text-gray-500">
                Submitted {{ $report->created_at->format('d M Y, H:i') }}
            </p>
        </div>

        <a href="{{ route('admin.reports.index') }}"
           class="text-emerald-600">
            Back to Reports
        </a>

    </div>

    @if(session('success'))
        <div class="bg-emerald-100 text-emerald-700 p-3 rounded-lg mb-5">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid md:grid-cols-2 gap-6">

        {{-- Report information --}}
        <div class="bg-white rounded-xl border p-6">

            <h2 class="font-bold text-lg mb-4">
                Report Information
            </h2>

            <div class="space-y-4">

                <div>
                    <p class="text-gray-500 text-sm">Report Type</p>
                    <p class="font-medium capitalize">
                        {{ $report->report_type }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500 text-sm">Reason</p>
                    <p class="font-medium">{{ $report->reason }}</p>
                </div>

                <div>
                    <p class="text-gray-500 text-sm">Description</p>
                    <p>{{ $report->description ?: 'No additional information.' }}</p>
                </div>

                <div>
                    <p class="text-gray-500 text-sm">Status</p>
                    <p class="font-semibold capitalize">
                        {{ str_replace('_', ' ', $report->status) }}
                    </p>
                </div>

            </div>

        </div>

        {{-- People involved --}}
        <div class="bg-white rounded-xl border p-6">

            <h2 class="font-bold text-lg mb-4">
                People Involved
            </h2>

            <div class="space-y-5">

                <div>
                    <p class="text-gray-500 text-sm">Reported By</p>
                    <p class="font-semibold">
                        {{ $report->reporter?->name ?? 'Deleted user' }}
                    </p>
                    <p class="text-gray-500 text-sm">
                        {{ $report->reporter?->email }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500 text-sm">Reported Seller</p>
                    <p class="font-semibold">
                        {{ $report->reportedUser?->name ?? 'Deleted user' }}
                    </p>
                    <p class="text-gray-500 text-sm">
                        {{ $report->reportedUser?->email }}
                    </p>
                </div>

            </div>

        </div>

        {{-- Product information --}}
        @if($report->report_type === 'product')
            <div class="bg-white rounded-xl border p-6 md:col-span-2">

                <h2 class="font-bold text-lg mb-4">
                    Reported Product
                </h2>

                @if($report->product)
                    <p class="font-semibold">
                        {{ $report->product->name }}
                    </p>

                    <p class="text-gray-500 text-sm mt-2">
                        Product ID: {{ $report->product->id }}
                    </p>
                @else
                    <p class="text-gray-500">
                        The reported product is no longer available.
                    </p>
                @endif

            </div>
        @endif

        {{-- Admin review --}}
        <div class="bg-white rounded-xl border p-6 md:col-span-2">

            <h2 class="font-bold text-lg mb-4">
                Investigation & Resolution
            </h2>

            <form method="POST"
                  action="{{ route('admin.reports.update', $report) }}">

                @csrf
                @method('PATCH')

                <div class="mb-5">

                    <label class="block mb-2 font-medium">
                        Update Report Status
                    </label>

                    <select name="status"
                            class="w-full border rounded-lg p-3"
                            required>

                        <option value="under_review"
                            @selected($report->status === 'under_review')>
                            Under Review
                        </option>

                        <option value="resolved"
                            @selected($report->status === 'resolved')>
                            Resolved
                        </option>

                        <option value="dismissed"
                            @selected($report->status === 'dismissed')>
                            Dismissed
                        </option>

                    </select>

                </div>

                <div class="mb-5">

                    <label class="block mb-2 font-medium">
                        Admin Notes
                    </label>

                    <textarea name="admin_notes"
                              rows="4"
                              class="w-full border rounded-lg p-3"
                              placeholder="Explain your investigation and action taken...">{{ old('admin_notes', $report->admin_notes) }}</textarea>

                </div>

                <button type="submit"
                        class="bg-amber-500 hover:bg-amber-600
                               text-white px-6 py-3 rounded-lg">
                    Update Report
                </button>

            </form>

        </div>

    </div>

</div>

@endsection
