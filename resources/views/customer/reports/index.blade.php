
@extends('layouts.seller')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">

    <h1 class="text-2xl font-bold mb-6">
        My Submitted Reports
    </h1>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50">
                <tr>
                    <th class="p-4">Report</th>
                    <th class="p-4">Reason</th>
                    <th class="p-4">Date</th>
                    <th class="p-4">Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($reports as $report)
                    <tr class="border-t">
                        <td class="p-4">
                            {{ ucfirst($report->report_type) }}
                        </td>

                        <td class="p-4">
                            {{ $report->reason }}
                        </td>

                        <td class="p-4">
                            {{ $report->created_at->format('d M Y') }}
                        </td>

                        <td class="p-4">
                            @php
                                $statuses = [
                                    'pending' => 'bg-amber-100 text-amber-700',
                                    'under_review' => 'bg-blue-100 text-blue-700',
                                    'resolved' => 'bg-emerald-100 text-emerald-700',
                                    'dismissed' => 'bg-gray-100 text-gray-700',
                                ];
                            @endphp

                            <span class="px-3 py-1 rounded-full text-xs font-medium
                                {{ $statuses[$report->status] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ ucwords(str_replace('_', ' ', $report->status)) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-6 text-center text-gray-500">
                            You haven't submitted any reports yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $reports->links() }}
    </div>

</div>
@endsection
