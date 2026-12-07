
@extends('layouts.admin')

@section('title', 'Notifications')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">

        <div>
            <div class="flex items-center gap-2 text-sm text-slate-500 mb-2">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-700">
                    Dashboard
                </a>
                <span>/</span>
                <span>Notifications</span>
            </div>

            <h1 class="text-2xl font-bold text-slate-900">
                Notifications
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Stay updated on reports and marketplace activities.
            </p>
        </div>

        @if($unreadCount > 0)
            <form action="{{ route('admin.notifications.read-all') }}" method="POST">
                @csrf
                @method('PATCH')

                <button type="submit"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold transition">

                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-width="2" stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M5 13l4 4L19 7"/>
                    </svg>

                    Mark all as read
                </button>
            </form>
        @endif

    </div>


    {{-- STATISTICS --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total notifications</p>
                    <h2 class="text-2xl font-bold text-slate-900 mt-2">
                        {{ $notifications->total() }}
                    </h2>
                </div>

                <div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center text-slate-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-width="1.8" stroke-linecap="round"
                              d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>
                    </svg>
                </div>
            </div>
        </div>


        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Unread notifications</p>
                    <h2 class="text-2xl font-bold text-amber-600 mt-2">
                        {{ $unreadCount }}
                    </h2>
                </div>

                <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-width="1.8" stroke-linecap="round"
                              d="M12 8v4m0 4h.01M4.93 19h14.14a2 2 0 0 0 1.73-3L13.73 3.5a2 2 0 0 0-3.46 0L3.2 16a2 2 0 0 0 1.73 3Z"/>
                    </svg>
                </div>
            </div>
        </div>


        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Read notifications</p>
                    <h2 class="text-2xl font-bold text-emerald-700 mt-2">
                        {{ max(0, $notifications->total() - $unreadCount) }}
                    </h2>
                </div>

                <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-width="2" stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>
        </div>

    </div>


    {{-- NOTIFICATION LIST --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">

            <div>
                <h2 class="font-bold text-slate-900">
                    Recent notifications
                </h2>

                <p class="text-xs text-slate-500 mt-1">
                    Your latest marketplace updates
                </p>
            </div>

            <span class="text-xs font-semibold px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700">
                {{ $unreadCount }} unread
            </span>

        </div>


        <div class="divide-y divide-slate-100">

            @forelse($notifications as $notification)

                @php
                    $data = $notification->data;

                    $isUnread = is_null($notification->read_at);

                    $reportType = $data['report_type'] ?? 'general';

                    $iconColor = $reportType === 'seller'
                        ? 'bg-amber-50 text-amber-600'
                        : 'bg-emerald-50 text-emerald-700';
                @endphp

                <div class="flex items-start gap-4 px-6 py-5
                    {{ $isUnread ? 'bg-emerald-50/40' : 'bg-white' }}
                    hover:bg-slate-50 transition">

                    {{-- ICON --}}
                    <div class="w-11 h-11 shrink-0 rounded-xl {{ $iconColor }} flex items-center justify-center">

                        @if($reportType === 'seller')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm10 0v6m-3-3h6"/>
                            </svg>
                        @else
                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M12 9v4m0 4h.01M5.5 19h13a2 2 0 0 0 1.73-3L13.73 4a2 2 0 0 0-3.46 0L3.77 16a2 2 0 0 0 1.73 3Z"/>
                            </svg>
                        @endif

                    </div>


                    {{-- CONTENT --}}
                    <div class="flex-1 min-w-0">

                        <div class="flex flex-wrap items-center gap-2">

                            <h3 class="text-sm font-bold text-slate-900">
                                {{ $data['message'] ?? 'New marketplace notification' }}
                            </h3>

                            @if($isUnread)
                                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                <span class="text-xs font-semibold text-emerald-700">
                                    New
                                </span>
                            @endif

                        </div>

                        <p class="text-sm text-slate-500 mt-1">
                            @if(isset($data['reporter_name']))
                                Submitted by {{ $data['reporter_name'] }}.
                            @endif

                            @if(isset($data['reason']))
                                Reason: {{ $data['reason'] }}
                            @endif
                        </p>

                        <p class="text-xs text-slate-400 mt-2">
                            {{ $notification->created_at->diffForHumans() }}
                        </p>

                        <div class="flex flex-wrap items-center gap-4 mt-3">

                            @if(!empty($data['url']))
                                <a href="{{ route('admin.notifications.read', $notification->id) }}"
                                   onclick="event.preventDefault(); document.getElementById('read-{{ $notification->id }}').submit();"
                                   class="text-xs font-bold text-emerald-700 hover:text-emerald-900">
                                    View details
                                </a>

                                <form id="read-{{ $notification->id }}"
                                      action="{{ route('admin.notifications.read', $notification->id) }}"
                                      method="POST" class="hidden">
                                    @csrf
                                    @method('PATCH')
                                </form>
                            @endif

                            <form action="{{ route('admin.notifications.destroy', $notification->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Delete this notification?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="text-xs font-medium text-slate-400 hover:text-red-600">
                                    Delete
                                </button>
                            </form>

                        </div>

                    </div>

                    {{-- STATUS --}}
                    <div class="hidden sm:block shrink-0">
                        @if($isUnread)
                            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-amber-100 text-amber-700">
                                Unread
                            </span>
                        @else
                            <span class="text-xs font-medium px-3 py-1 rounded-full bg-slate-100 text-slate-500">
                                Read
                            </span>
                        @endif
                    </div>

                </div>

            @empty

                <div class="py-20 px-6 text-center">

                    <div class="w-16 h-16 rounded-full bg-slate-100 mx-auto flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-slate-400" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="1.8" stroke-linecap="round"
                                  d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                        </svg>
                    </div>

                    <h3 class="text-lg font-bold text-slate-800">
                        You're all caught up!
                    </h3>

                    <p class="text-sm text-slate-500 mt-2">
                        You don't have any notifications yet.
                    </p>

                </div>

            @endforelse

        </div>


        {{-- PAGINATION --}}
        @if($notifications->hasPages())

            <div class="px-6 py-5 border-t border-slate-100">
                {{ $notifications->links() }}
            </div>

        @endif

    </div>

</div>




@endsection