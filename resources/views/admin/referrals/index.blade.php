@extends('layouts.admin')

@section('content')
<div class="min-h-screen bg-[#FAFAF7] py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col md:flex-row md:items-center
                    md:justify-between gap-4 mb-8">

            <div>
                <h1 class="text-2xl font-bold text-[#1C1917]">
                    Referral Management
                </h1>
                <p class="text-stone-500 mt-1">
                    Manage referral rewards, points and advertising packages.
                </p>
            </div>

            <a href="{{ route('admin.promotion-packages.index') }}"
               class="inline-flex items-center justify-center gap-2
                      bg-[#047857] text-white px-5 py-3 rounded-xl
                      font-semibold hover:bg-emerald-800">
                <i class="fa-solid fa-box"></i>
                Manage Ad Packages
            </a>
        </div>

        {{-- Statistics --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3
                    gap-5 mb-8">

            @php
                $stats = [
                    ['Total Referrals', $totalReferrals, 'fa-users', 'blue'],
                    ['Successful Referrals', $successfulReferrals, 'fa-check-circle', 'green'],
                    ['Pending Referrals', $pendingReferrals, 'fa-clock', 'amber'],
                    ['Rejected Referrals', $rejectedReferrals, 'fa-ban', 'red'],
                    ['Points Awarded', number_format($totalPointsAwarded), 'fa-coins', 'emerald'],
                    ['Points Redeemed', number_format($totalPointsRedeemed), 'fa-gift', 'purple'],
                ];
            @endphp

            @foreach($stats as $stat)
                <div class="bg-white rounded-2xl p-5 border border-stone-100 shadow-sm">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-stone-500">
                                {{ $stat[0] }}
                            </p>
                            <h2 class="text-2xl font-bold text-[#1C1917] mt-2">
                                {{ $stat[1] }}
                            </h2>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-emerald-50
                                    text-[#047857] flex items-center justify-center">
                            <i class="fa-solid {{ $stat[2] }} text-xl"></i>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Settings --}}
        <div class="bg-white rounded-2xl border border-stone-100
                    shadow-sm p-6 mb-8">

            <div class="mb-5">
                <h2 class="font-bold text-lg text-[#1C1917]">
                    Referral Programme Settings
                </h2>
                <p class="text-sm text-stone-500">
                    Configure the points awarded for each successful referral.
                </p>
            </div>

            <form action="{{ route('admin.referrals.settings') }}"
                  method="POST"
                  class="flex flex-col md:flex-row gap-5 md:items-end">

                @csrf
                @method('PUT')

                <div class="flex-1">
                    <label class="block text-sm font-semibold mb-2">
                        Reward points per referral
                    </label>

                    <input type="number"
                           name="reward_points"
                           min="1"
                           value="{{ old('reward_points', $settings->reward_points) }}"
                           class="w-full rounded-xl border-stone-300
                                  focus:border-emerald-600 focus:ring-emerald-600">
                    @error('reward_points')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-2">
                    <input type="hidden" name="is_enabled" value="0">

                    <input type="checkbox"
                           name="is_enabled"
                           value="1"
                           id="referral_enabled"
                           @checked($settings->is_enabled)
                           class="rounded text-[#047857]">

                    <label for="referral_enabled" class="text-sm font-medium">
                        Programme enabled
                    </label>
                </div>

                <button type="submit"
                        class="bg-[#047857] text-white px-6 py-3
                               rounded-xl font-semibold hover:bg-emerald-800">
                    Save Settings
                </button>
            </form>
        </div>

        {{-- Top referrers --}}
        <div class="bg-white rounded-2xl border border-stone-100
                    shadow-sm p-6 mb-8">

            <h2 class="font-bold text-lg mb-5">
                Top Referrers
            </h2>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-stone-500 border-b">
                        <tr>
                            <th class="py-3">User</th>
                            <th class="py-3">Total Referrals</th>
                            <th class="py-3">Successful</th>
                            <th class="py-3">Points Balance</th>
                            <th class="py-3">Status</th>
                            <th class="py-3">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        @forelse($topReferrers as $user)
                            <tr>
                                <td class="py-4">
                                    <p class="font-semibold">{{ $user->name }}</p>
                                    <p class="text-stone-500">{{ $user->email }}</p>
                                </td>

                                <td>{{ $user->referrals_count }}</td>

                                <td>{{ $user->successful_referrals_count }}</td>

                                <td class="font-semibold">
                                    {{ number_format($user->points_balance) }}
                                </td>

                                <td>
                                    <span class="px-3 py-1 rounded-full text-xs
                                        {{ $user->status === 'active'
                                            ? 'bg-emerald-100 text-emerald-700'
                                            : 'bg-red-100 text-red-700' }}">
                                        {{ ucfirst($user->status) }}
                                    </span>
                                </td>

                                <td>
                                    <form method="POST"
                                          action="{{ route('admin.referrals.toggle-status', $user) }}">
                                        @csrf

                                        <button type="submit"
                                                onclick="return confirm('Change this user account status?')"
                                                class="text-red-600 hover:underline">
                                            {{ $user->status === 'active'
                                                ? 'Suspend'
                                                : 'Reactivate' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-stone-500">
                                    No referral activity yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Suspicious referrals --}}
        <div class="bg-white rounded-2xl border border-red-100
                    shadow-sm p-6 mb-8">

            <h2 class="font-bold text-lg text-red-700 mb-4">
                <i class="fa-solid fa-triangle-exclamation mr-2"></i>
                Suspicious Referral Activity
            </h2>

            @forelse($suspiciousReferrals as $referral)
                <div class="flex flex-col md:flex-row md:items-center
                            justify-between gap-4 py-4 border-b last:border-0">

                    <div>
                        <p class="font-semibold">
                            {{ $referral->referrer->name ?? 'Unknown referrer' }}
                            <span class="text-stone-400">referred</span>
                            {{ $referral->referredUser->name ?? 'Unknown user' }}
                        </p>

                        <p class="text-sm text-red-600 mt-1">
                            {{ $referral->flag_reason }}
                        </p>
                    </div>

                    <span class="text-xs px-3 py-1 rounded-full
                                 bg-red-100 text-red-700">
                        Flagged
                    </span>
                </div>
            @empty
                <p class="text-sm text-stone-500">
                    No flagged referrals at the moment.
                </p>
            @endforelse
        </div>

        {{-- Referral list --}}
        <div class="bg-white rounded-2xl border border-stone-100
                    shadow-sm p-6">

            <h2 class="font-bold text-lg mb-5">
                All Referrals
            </h2>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-stone-500 border-b">
                        <tr>
                            <th class="py-3">Referrer</th>
                            <th class="py-3">Referred User</th>
                            <th class="py-3">Date</th>
                            <th class="py-3">Status</th>
                            <th class="py-3">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        @forelse($referrals as $referral)
                            <tr>
                                <td class="py-4">
                                    {{ $referral->referrer->name ?? 'Unknown' }}
                                </td>

                                <td>
                                    {{ $referral->referredUser->name ?? 'Unknown' }}
                                </td>

                                <td>
                                    {{ $referral->created_at->format('d M Y') }}
                                </td>

                                <td>
                                    <span class="px-3 py-1 rounded-full text-xs
                                        @class([
                                            'bg-amber-100 text-amber-700' => $referral->status === 'pending',
                                            'bg-emerald-100 text-emerald-700' => $referral->status === 'rewarded',
                                            'bg-red-100 text-red-700' => $referral->status === 'rejected',
                                        ])">
                                        {{ ucfirst($referral->status) }}
                                    </span>
                                </td>

                                <td>
                                    @if($referral->status === 'pending')
                                        <div class="flex gap-3">

                                            <form method="POST"
                                                  action="{{ route('admin.referrals.approve', $referral) }}">
                                                @csrf

                                                <button class="text-emerald-700 font-semibold">
                                                    Approve
                                                </button>
                                            </form>

                                            <form method="POST"
                                                  action="{{ route('admin.referrals.reject', $referral) }}">
                                                @csrf

                                                <input type="hidden"
                                                       name="admin_notes"
                                                       value="Rejected after admin review.">

                                                <button onclick="return confirm('Reject this referral?')"
                                                        class="text-red-600 font-semibold">
                                                    Reject
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-stone-400">Reviewed</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-stone-500">
                                    No referrals found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $referrals->links() }}
            </div>
        </div>

    </div>
</div>
@endsection