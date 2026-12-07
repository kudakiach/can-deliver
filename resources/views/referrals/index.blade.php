
@extends('layouts.seller')

@section('content')

<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Page heading --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                    Refer & Earn
                </h1>
                <p class="text-gray-500 mt-1">
                    Invite friends, earn reward points and promote your listings.
                </p>
            </div>

            <div class="flex items-center gap-2 bg-indigo-50 text-indigo-700 px-4 py-3 rounded-xl">
                <i class="fa-solid fa-gift text-xl"></i>
                <span class="font-semibold">Rewards Programme</span>
            </div>
        </div>

        {{-- Success messages --}}
        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 text-green-700 border border-green-200">
                <i class="fa-solid fa-circle-check mr-2"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- Points balance --}}
        <div class="bg-gradient-to-r from-indigo-700 via-indigo-600 to-violet-600 rounded-2xl p-6 md:p-8 text-white shadow-lg mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">

                <div>
                    <p class="text-indigo-100 text-sm font-medium">
                        YOUR AVAILABLE REWARD POINTS
                    </p>

                    <div class="flex items-center gap-3 mt-3">
                        <i class="fa-solid fa-coins text-3xl text-yellow-300"></i>
                        <h2 class="text-4xl md:text-5xl font-bold">
                            {{ number_format($availablePoints) }}
                        </h2>
                    </div>

                    <p class="text-indigo-100 text-sm mt-3">
                        Earn more points by inviting friends to our marketplace.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('promotions.redeem') }}"
                       class="bg-white text-indigo-700 px-5 py-3 rounded-xl font-semibold text-center hover:bg-indigo-50 transition">
                        <i class="fa-solid fa-bullhorn mr-2"></i>
                        Promote a Listing
                    </a>

                    <a href="#referral-link"
                       class="border border-white/40 text-white px-5 py-3 rounded-xl font-semibold text-center hover:bg-white/10 transition">
                        <i class="fa-solid fa-share-nodes mr-2"></i>
                        Invite Friends
                    </a>
                </div>

            </div>
        </div>

        {{-- Statistics --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-gray-500">Total Referrals</p>
                        <h3 class="text-2xl font-bold text-gray-900 mt-2">
                            {{ number_format($totalReferrals) }}
                        </h3>
                    </div>
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center">
                        <i class="fa-solid fa-users text-xl"></i>
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-3">Friends invited</p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-gray-500">Successful Referrals</p>
                        <h3 class="text-2xl font-bold text-green-600 mt-2">
                            {{ number_format($successfulReferrals) }}
                        </h3>
                    </div>
                    <div class="w-12 h-12 bg-green-50 text-green-600 rounded-xl flex items-center justify-center">
                        <i class="fa-solid fa-user-check text-xl"></i>
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-3">Verified friends</p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-gray-500">Pending Referrals</p>
                        <h3 class="text-2xl font-bold text-orange-500 mt-2">
                            {{ number_format($pendingReferrals) }}
                        </h3>
                    </div>
                    <div class="w-12 h-12 bg-orange-50 text-orange-500 rounded-xl flex items-center justify-center">
                        <i class="fa-solid fa-clock text-xl"></i>
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-3">Awaiting verification</p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-gray-500">Total Points Earned</p>
                        <h3 class="text-2xl font-bold text-indigo-600 mt-2">
                            {{ number_format($totalEarned) }}
                        </h3>
                    </div>
                    <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center">
                        <i class="fa-solid fa-trophy text-xl"></i>
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-3">
                    {{ number_format($totalRedeemed) }} points redeemed
                </p>
            </div>

        </div>

        {{-- Referral link section --}}
        <div id="referral-link" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-8">

            <div class="mb-5">
                <h2 class="text-lg font-bold text-gray-900">
                    Invite friends and earn points
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Share your personal referral link with friends and family.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Referral code --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Your Referral Code
                    </label>

                    <div class="flex items-center border border-gray-200 rounded-xl overflow-hidden">
                        <div class="flex-1 px-4 py-3 font-bold tracking-wider text-indigo-700">
                            {{ $user->referral_code }}
                        </div>

                        <button type="button"
                            onclick="copyReferralCode()"
                            class="bg-gray-100 hover:bg-gray-200 px-5 py-3 text-gray-700 font-semibold transition">
                            <i class="fa-regular fa-copy mr-1"></i>
                            Copy
                        </button>
                    </div>
                </div>

                {{-- Referral URL --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Your Referral Link
                    </label>

                    <div class="flex items-center border border-gray-200 rounded-xl overflow-hidden">
                        <input
                            id="referralUrl"
                            type="text"
                            readonly
                            value="{{ $referralLink }}"
                            class="flex-1 min-w-0 px-4 py-3 text-sm text-gray-600 outline-none bg-white">

                        <button type="button"
                            onclick="copyReferralLink()"
                            class="bg-indigo-600 hover:bg-indigo-700 px-5 py-3 text-white font-semibold transition">
                            <i class="fa-regular fa-copy mr-1"></i>
                            Copy Link
                        </button>
                    </div>
                </div>

            </div>

            {{-- Share buttons --}}
            <div class="mt-6 pt-5 border-t border-gray-100">
                <p class="text-sm font-semibold text-gray-700 mb-3">
                    Share your invitation
                </p>

                <div class="flex flex-wrap gap-3">

                    <a href="https://wa.me/?text={{ urlencode('Join our marketplace using my referral link: ' . $referralLink) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl font-medium transition">
                        <i class="fa-brands fa-whatsapp text-lg"></i>
                        WhatsApp
                    </a>

                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($referralLink) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl font-medium transition">
                        <i class="fa-brands fa-facebook-f"></i>
                        Facebook
                    </a>

                    <button type="button"
                        onclick="shareReferralLink()"
                        class="inline-flex items-center gap-2 bg-gray-800 hover:bg-black text-white px-5 py-3 rounded-xl font-medium transition">
                        <i class="fa-solid fa-share-nodes"></i>
                        More options
                    </button>

                </div>
            </div>

            <div id="copyMessage" class="hidden mt-4 text-sm text-green-600 font-medium">
                <i class="fa-solid fa-circle-check mr-1"></i>
                Copied successfully!
            </div>

        </div>

        {{-- How it works --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-8">
            <h2 class="text-lg font-bold text-gray-900 mb-6">
                How the rewards programme works
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="flex gap-4">
                    <div class="w-11 h-11 shrink-0 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center">
                        <i class="fa-solid fa-link text-lg"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">1. Share your link</h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Invite friends using your unique referral code or link.
                        </p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <div class="w-11 h-11 shrink-0 bg-green-50 text-green-600 rounded-xl flex items-center justify-center">
                        <i class="fa-solid fa-user-check text-lg"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">2. They join</h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Your friend registers and verifies their email address.
                        </p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <div class="w-11 h-11 shrink-0 bg-yellow-50 text-yellow-600 rounded-xl flex items-center justify-center">
                        <i class="fa-solid fa-coins text-lg"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">3. Earn points</h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Receive reward points and redeem them to promote your listings.
                        </p>
                    </div>
                </div>

            </div>
        </div>

        {{-- Recent referrals --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-8 overflow-hidden">

            <div class="p-6 border-b border-gray-100">
                <h2 class="text-lg font-bold text-gray-900">Recent Referrals</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Track the friends who joined through your invitation.
                </p>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-4">User</th>
                            <th class="px-6 py-4">Date Joined</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Reward</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($referrals as $referral)

                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4">
                                    <div class="font-semibold text-gray-900">
                                        {{ $referral->referredUser?->name ?? 'Registered User' }}
                                    </div>
                                    <div class="text-xs text-gray-400 mt-1">
                                        {{ $referral->referredUser?->email ?? 'Unavailable' }}
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $referral->created_at->format('d M Y') }}
                                </td>

                                <td class="px-6 py-4">
                                    @if($referral->status === 'rewarded')
                                        <span class="inline-flex items-center gap-1 bg-green-50 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                                            <i class="fa-solid fa-check-circle"></i>
                                            Rewarded
                                        </span>
                                    @elseif($referral->status === 'pending')
                                        <span class="inline-flex items-center gap-1 bg-orange-50 text-orange-700 px-3 py-1 rounded-full text-xs font-semibold">
                                            <i class="fa-solid fa-clock"></i>
                                            Pending
                                        </span>
                                    @else
                                        <span class="inline-flex items-center bg-red-50 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">
                                            Rejected
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 font-semibold text-gray-900">
                                    @if($referral->status === 'rewarded')
                                        <span class="text-green-600">+100 points</span>
                                    @else
                                        <span class="text-gray-400">--</span>
                                    @endif
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center">
                                    <div class="w-14 h-14 mx-auto bg-gray-100 rounded-full flex items-center justify-center text-gray-400 mb-3">
                                        <i class="fa-solid fa-users text-xl"></i>
                                    </div>

                                    <h3 class="font-semibold text-gray-800">
                                        No referrals yet
                                    </h3>

                                    <p class="text-sm text-gray-500 mt-1">
                                        Share your referral link and start earning points.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>
        </div>

        {{-- Reward history --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

            <div class="p-6 border-b border-gray-100">
                <h2 class="text-lg font-bold text-gray-900">
                    Points Transaction History
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Your recent points earnings and redemptions.
                </p>
            </div>

            <div class="divide-y divide-gray-100">

                @forelse($transactions as $transaction)

                    <div class="flex items-center justify-between gap-4 p-5 hover:bg-gray-50">

                        <div class="flex items-center gap-3 min-w-0">

                            <div class="w-11 h-11 shrink-0 rounded-full flex items-center justify-center
                                {{ $transaction->points > 0 ? 'bg-green-50 text-green-600' : 'bg-orange-50 text-orange-600' }}">

                                @if($transaction->points > 0)
                                    <i class="fa-solid fa-arrow-down"></i>
                                @else
                                    <i class="fa-solid fa-arrow-up"></i>
                                @endif

                            </div>

                            <div class="min-w-0">
                                <h3 class="font-semibold text-gray-900 text-sm">
                                    {{ $transaction->description }}
                                </h3>

                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $transaction->created_at->format('d M Y, h:i A') }}
                                </p>
                            </div>

                        </div>

                        <div class="font-bold whitespace-nowrap
                            {{ $transaction->points > 0 ? 'text-green-600' : 'text-orange-600' }}">

                            {{ $transaction->points > 0 ? '+' : '' }}
                            {{ number_format($transaction->points) }} pts

                        </div>

                    </div>

                @empty

                    <div class="p-10 text-center">
                        <i class="fa-solid fa-receipt text-3xl text-gray-300"></i>
                        <p class="font-semibold text-gray-700 mt-3">
                            No transactions yet
                        </p>
                        <p class="text-sm text-gray-500 mt-1">
                            Your points activity will appear here.
                        </p>
                    </div>

                @endforelse

            </div>
        </div>

    </div>
</div>

{{-- Copy and sharing functionality --}}
<script>
    const referralCode = @json($user->referral_code);
    const referralUrl = @json($referralLink);

    async function copyText(text) {
        try {
            await navigator.clipboard.writeText(text);
            showCopyMessage();
        } catch (error) {
            const input = document.createElement('textarea');
            input.value = text;
            input.style.position = 'fixed';
            input.style.opacity = '0';
            document.body.appendChild(input);
            input.select();

            const copied = document.execCommand('copy');
            input.remove();

            if (copied) {
                showCopyMessage();
            }
        }
    }

    function copyReferralCode() {
        copyText(referralCode);
    }

    function copyReferralLink() {
        copyText(referralUrl);
    }

    function showCopyMessage() {
        const message = document.getElementById('copyMessage');

        message.classList.remove('hidden');

        setTimeout(() => {
            message.classList.add('hidden');
        }, 3000);
    }

    async function shareReferralLink() {
        const shareData = {
            title: 'Join our marketplace',
            text: 'Join our marketplace using my referral link!',
            url: referralUrl
        };

        if (navigator.share) {
            try {
                await navigator.share(shareData);
            } catch (error) {
                if (error.name !== 'AbortError') {
                    copyReferralLink();
                }
            }
        } else {
            copyReferralLink();
        }
    }
</script>

@endsection
