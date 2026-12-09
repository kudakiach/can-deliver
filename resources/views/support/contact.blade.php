
@extends('layouts.app')

@section('title', 'Contact Support | CanDeliver')

@section('content')
<div class="min-h-screen bg-[#FAFAF7]">

    {{-- Page header --}}
    <section class="bg-emerald-800 px-4 py-12 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <a href="{{ route('support.index') }}"
               class="inline-flex items-center gap-2 text-sm text-emerald-100 transition hover:text-white">
                <i class="fa-solid fa-arrow-left"></i>
                Back to Help Centre
            </a>

            <div class="mt-7 max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs font-semibold text-emerald-50">
                    <i class="fa-solid fa-headset text-amber-300"></i>
                    CanDeliver Customer Support
                </span>

                <h1 class="mt-5 text-3xl font-extrabold text-white sm:text-4xl">
                    How can we help you?
                </h1>

                <p class="mt-3 text-sm leading-7 text-emerald-100 sm:text-base">
                    Tell us what's happening. Our support team will review your request and respond using your email address.
                </p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-3">

            {{-- Contact form --}}
            <div class="lg:col-span-2">

                @if(session('success'))
                    <div class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-5 text-emerald-800">
                        <i class="fa-solid fa-circle-check mt-0.5 text-lg"></i>
                        <div>
                            <h3 class="font-bold">Support request submitted</h3>
                            <p class="mt-1 text-sm leading-6">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-5">
                        <div class="flex items-center gap-2 font-bold text-red-800">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            Please check the form
                        </div>

                        <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-700">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm sm:p-8">

                    <div class="mb-7 border-b border-gray-100 pb-5">
                        <h2 class="text-xl font-bold text-[#1C1917]">Submit a support request</h2>
                        <p class="mt-2 text-sm text-gray-500">
                            Fields marked with <span class="text-red-500">*</span> are required.
                        </p>
                    </div>

                    @auth
                        <div class="mb-6 flex items-start gap-3 rounded-xl bg-emerald-50 p-4">
                            <i class="fa-solid fa-user-check mt-0.5 text-emerald-700"></i>
                            <div>
                                <p class="text-sm font-semibold text-emerald-900">
                                    You're submitting as {{ auth()->user()->name }}
                                </p>
                                <p class="mt-1 text-xs leading-5 text-emerald-800">
                                    Your account details will be used to associate this request with your CanDeliver account.
                                </p>
                            </div>
                        </div>
                    @else
                        <div class="mb-6 flex items-start gap-3 rounded-xl bg-amber-50 p-4">
                            <i class="fa-solid fa-envelope mt-0.5 text-amber-700"></i>
                            <div>
                                <p class="text-sm font-semibold text-amber-900">
                                    Need help without an account?
                                </p>
                                <p class="mt-1 text-xs leading-5 text-amber-800">
                                    No problem. Enter your name and email address. You can submit a support request as a guest.
                                </p>
                            </div>
                        </div>
                    @endauth

                    <form action="{{ route('support.store') }}" method="POST" class="space-y-6">
                        @csrf

                        {{-- Contact details --}}
                        <div class="grid gap-5 sm:grid-cols-2">

                            <div>
                                <label for="name" class="mb-2 block text-sm font-semibold text-gray-700">
                                    Full name <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    value="{{ old('name', auth()->user()->name ?? '') }}"
                                    required
                                    maxlength="120"
                                    @auth readonly @endauth
                                    placeholder="Enter your full name"
                                    class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 @auth bg-gray-50 @endauth"
                                >

                                @error('name')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="mb-2 block text-sm font-semibold text-gray-700">
                                    Email address <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    value="{{ old('email', auth()->user()->email ?? '') }}"
                                    required
                                    maxlength="255"
                                    @auth readonly @endauth
                                    placeholder="you@example.com"
                                    class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 @auth bg-gray-50 @endauth"
                                >

                                @error('email')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        {{-- Category --}}
                        <div>
                            <label for="category" class="mb-2 block text-sm font-semibold text-gray-700">
                                What do you need help with? <span class="text-red-500">*</span>
                            </label>

                            <select
                                name="category"
                                id="category"
                                required
                                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-700 outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                            >
                                <option value="">Select a support category</option>

                                <option value="account" @selected(old('category', request('category')) === 'account')>
                                    Account & Security
                                </option>

                                <option value="buying" @selected(old('category', request('category')) === 'buying')>
                                    Buying Products
                                </option>

                                <option value="selling" @selected(old('category', request('category')) === 'selling')>
                                    Selling on CanDeliver
                                </option>

                                <option value="promotions" @selected(old('category', request('category')) === 'promotions')>
                                    Ads & Promotions
                                </option>

                                <option value="referrals" @selected(old('category', request('category')) === 'referrals')>
                                    Referral Programme
                                </option>

                                <option value="safety" @selected(old('category', request('category')) === 'safety')>
                                    Safety & Reporting
                                </option>

                                <option value="other" @selected(old('category', request('category')) === 'other')>
                                    Other
                                </option>
                            </select>

                            @error('category')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Subject --}}
                        <div>
                            <label for="subject" class="mb-2 block text-sm font-semibold text-gray-700">
                                Subject <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                name="subject"
                                id="subject"
                                value="{{ old('subject') }}"
                                required
                                maxlength="180"
                                placeholder="Briefly describe your issue"
                                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                            >

                            @error('subject')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Message --}}
                        <div>
                            <div class="mb-2 flex items-center justify-between gap-3">
                                <label for="message" class="block text-sm font-semibold text-gray-700">
                                    Your message <span class="text-red-500">*</span>
                                </label>

                                <span class="text-xs text-gray-400">Minimum 10 characters</span>
                            </div>

                            <textarea
                                name="message"
                                id="message"
                                rows="7"
                                required
                                minlength="10"
                                maxlength="10000"
                                placeholder="Please explain your issue in detail. Include any relevant information that may help us assist you."
                                class="w-full resize-y rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm leading-6 text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                            >{{ old('message') }}</textarea>

                            <div class="mt-2 flex items-center justify-between">
                                @error('message')
                                    <p class="text-xs text-red-600">{{ $message }}</p>
                                @else
                                    <p class="text-xs text-gray-400">Do not include your password or other sensitive information.</p>
                                @enderror

                                <span id="messageCount" class="text-xs text-gray-400">0 / 10000</span>
                            </div>
                        </div>

                        {{-- Privacy notice --}}
                        <div class="rounded-xl border border-gray-100 bg-gray-50 p-4">
                            <div class="flex items-start gap-3">
                                <i class="fa-solid fa-lock mt-0.5 text-emerald-700"></i>
                                <p class="text-xs leading-6 text-gray-500">
                                    Your contact information and message will be used to handle your support request. Please do not submit passwords, payment PINs or other confidential information.
                                </p>
                            </div>
                        </div>

                        {{-- Submit --}}
                        <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                            <a href="{{ route('support.index') }}"
                               class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 px-5 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                                Cancel
                            </a>

                            <button
                                type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-700 px-7 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-4 focus:ring-emerald-500/20"
                            >
                                <i class="fa-solid fa-paper-plane"></i>
                                Submit Support Request
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            {{-- Sidebar --}}
            <aside class="space-y-5">

                <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                        <i class="fa-solid fa-circle-info text-lg"></i>
                    </div>

                    <h3 class="mt-4 font-bold text-[#1C1917]">What happens next?</h3>

                    <div class="mt-5 space-y-5">
                        <div class="flex gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-xs font-bold text-emerald-800">1</span>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Submit your request</p>
                                <p class="mt-1 text-xs leading-5 text-gray-500">Tell us what you need help with.</p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-xs font-bold text-emerald-800">2</span>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">We review your issue</p>
                                <p class="mt-1 text-xs leading-5 text-gray-500">Our support team reviews your request.</p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-xs font-bold text-emerald-800">3</span>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Receive a response</p>
                                <p class="mt-1 text-xs leading-5 text-gray-500">We'll respond using your submitted email address.</p>
                            </div>
                        </div>
                    </div>
                </div>

                @auth
                    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                            <i class="fa-solid fa-ticket text-lg"></i>
                        </div>

                        <h3 class="mt-4 font-bold text-[#1C1917]">Already submitted a request?</h3>

                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            View your existing support requests and continue your conversations with our team.
                        </p>

                        <a href="{{ route('support.tickets') }}"
                           class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-emerald-200 px-4 py-3 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-50">
                            <i class="fa-solid fa-folder-open"></i>
                            View My Tickets
                        </a>
                    </div>
                @else
                    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                            <i class="fa-solid fa-user-plus text-lg"></i>
                        </div>

                        <h3 class="mt-4 font-bold text-[#1C1917]">Join CanDeliver</h3>

                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Create an account to enjoy the marketplace and manage your support requests from your dashboard.
                        </p>

                        <a href="{{ route('register') }}"
                           class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-amber-400 px-4 py-3 text-sm font-bold text-emerald-950 transition hover:bg-amber-300">
                            Create an Account
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                @endauth

                <div class="rounded-2xl bg-emerald-900 p-6 text-white">
                    <i class="fa-solid fa-shield-halved text-2xl text-amber-300"></i>
                    <h3 class="mt-4 font-bold">Your safety matters</h3>
                    <p class="mt-2 text-sm leading-6 text-emerald-100">
                        Never share your password, M-Pesa PIN or account verification codes with anyone claiming to be a support agent.
                    </p>
                </div>

            </aside>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const message = document.getElementById('message');
    const counter = document.getElementById('messageCount');

    if (!message || !counter) return;

    function updateCount() {
        counter.textContent = `${message.value.length} / 10000`;
    }

    message.addEventListener('input', updateCount);
    updateCount();
});
</script>
@endsection
