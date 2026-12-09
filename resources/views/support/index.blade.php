
@extends('layouts.app')

@section('title', 'Help & Support | CanDeliver')

@section('content')
<div class="min-h-screen bg-[#FAFAF7]">

    {{-- Hero --}}
    <section class="relative overflow-hidden bg-emerald-800">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute -right-20 -top-24 h-80 w-80 rounded-full border-[35px] border-white"></div>
            <div class="absolute -bottom-32 -left-20 h-96 w-96 rounded-full border-[45px] border-white"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-4 py-16 text-center sm:px-6 lg:px-8 lg:py-20">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-sm font-medium text-emerald-50">
                <i class="fa-solid fa-headset text-amber-300"></i>
                CanDeliver Support Centre
            </span>

            <h1 class="mt-6 text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">
                How can we help you?
            </h1>

            <p class="mx-auto mt-4 max-w-2xl text-base leading-7 text-emerald-100 sm:text-lg">
                Find answers to common questions about buying, selling, promotions and using CanDeliver.
            </p>

            {{-- FAQ search --}}
            <div class="mx-auto mt-8 max-w-2xl">
                <label for="helpSearch" class="sr-only">Search help articles</label>

                <div class="flex items-center rounded-xl bg-white p-2 shadow-xl ring-1 ring-black/5">
                    <i class="fa-solid fa-magnifying-glass ml-3 text-gray-400"></i>

                    <input
                        id="helpSearch"
                        type="search"
                        placeholder="Search for answers..."
                        class="min-w-0 flex-1 border-0 bg-transparent px-3 py-3 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-0"
                    >

                    <button
                        type="button"
                        onclick="document.getElementById('faqSection').scrollIntoView({behavior:'smooth'})"
                        class="rounded-lg bg-amber-500 px-5 py-3 text-sm font-bold text-white transition hover:bg-amber-600"
                    >
                        Search
                    </button>
                </div>

                <p class="mt-3 text-xs text-emerald-100">
                    Try searching for "account", "promotion", "referral" or "report".
                </p>
            </div>
        </div>
    </section>

    {{-- Quick support options --}}
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-8 text-center">
            <h2 class="text-2xl font-bold text-[#1C1917]">What do you need help with?</h2>
            <p class="mt-2 text-sm text-gray-500">
                Choose a topic to find relevant information.
            </p>
        </div>

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

            @php
                $helpCategories = [
                    [
                        'name' => 'Account & Security',
                        'description' => 'Registration, login, email verification and account settings.',
                        'icon' => 'fa-user-shield',
                        'color' => 'emerald',
                        'category' => 'account',
                    ],
                    [
                        'name' => 'Buying Products',
                        'description' => 'Finding products, contacting sellers and safe buying.',
                        'icon' => 'fa-cart-shopping',
                        'color' => 'blue',
                        'category' => 'buying',
                    ],
                    [
                        'name' => 'Selling on CanDeliver',
                        'description' => 'Seller profiles, adding products and managing listings.',
                        'icon' => 'fa-store',
                        'color' => 'amber',
                        'category' => 'selling',
                    ],
                    [
                        'name' => 'Ads & Promotions',
                        'description' => 'Promoting listings, reward points and M-Pesa payments.',
                        'icon' => 'fa-bullhorn',
                        'color' => 'purple',
                        'category' => 'promotions',
                    ],
                    [
                        'name' => 'Referral Programme',
                        'description' => 'Inviting friends, earning points and redeeming rewards.',
                        'icon' => 'fa-gift',
                        'color' => 'pink',
                        'category' => 'referrals',
                    ],
                    [
                        'name' => 'Safety & Reporting',
                        'description' => 'Reporting suspicious sellers, products and activities.',
                        'icon' => 'fa-shield-halved',
                        'color' => 'red',
                        'category' => 'safety',
                    ],
                ];
            @endphp

            @foreach($helpCategories as $category)
                <a
                    href="{{ route('support.create', ['category' => $category['category']]) }}"
                    class="group rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-lg"
                >
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl
                        @if($category['color'] === 'emerald') bg-emerald-50 text-emerald-700
                        @elseif($category['color'] === 'blue') bg-blue-50 text-blue-700
                        @elseif($category['color'] === 'amber') bg-amber-50 text-amber-700
                        @elseif($category['color'] === 'purple') bg-purple-50 text-purple-700
                        @elseif($category['color'] === 'pink') bg-pink-50 text-pink-700
                        @else bg-red-50 text-red-700 @endif">
                        <i class="fa-solid {{ $category['icon'] }} text-xl"></i>
                    </div>

                    <h3 class="mt-5 font-bold text-[#1C1917] group-hover:text-emerald-700">
                        {{ $category['name'] }}
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-gray-500">
                        {{ $category['description'] }}
                    </p>

                    <span class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-emerald-700">
                        Get help
                        <i class="fa-solid fa-arrow-right text-xs transition group-hover:translate-x-1"></i>
                    </span>
                </a>
            @endforeach

        </div>
    </section>

    {{-- FAQs --}}
    <section id="faqSection" class="border-y border-gray-100 bg-white py-14">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <span class="text-sm font-bold uppercase tracking-wider text-emerald-700">
                    Frequently asked questions
                </span>
                <h2 class="mt-2 text-2xl font-bold text-[#1C1917] sm:text-3xl">
                    Find answers quickly
                </h2>
                <p class="mt-3 text-sm text-gray-500">
                    Here are answers to some common questions from our community.
                </p>
            </div>

            @php
                $faqs = [
                    [
                        'category' => 'account',
                        'question' => 'How do I create a CanDeliver account?',
                        'answer' => 'Select Register, provide your name, email address and the requested details, then follow the email verification instructions to activate your account.',
                    ],
                    [
                        'category' => 'account',
                        'question' => 'I cannot log in to my account. What should I do?',
                        'answer' => 'Check that your email and password are correct. If you have forgotten your password, use the Forgot Password option. Also check your email for any account verification messages.',
                    ],
                    [
                        'category' => 'selling',
                        'question' => 'How do I start selling on CanDeliver?',
                        'answer' => 'Create an account, complete the seller registration or profile process, and follow any verification steps required before publishing products.',
                    ],
                    [
                        'category' => 'selling',
                        'question' => 'Can I sell as an individual without registering a business?',
                        'answer' => 'CanDeliver supports individual sellers as well as businesses. Complete the seller profile using the appropriate seller type and provide the required information.',
                    ],
                    [
                        'category' => 'selling',
                        'question' => 'Why can I not publish a product?',
                        'answer' => 'Your email may not be verified, your seller account may still be awaiting approval, or your listing may need changes. Check your account notifications for details.',
                    ],
                    [
                        'category' => 'buying',
                        'question' => 'How do I contact a seller?',
                        'answer' => 'Open a product listing and use the contact options provided by the seller. Discuss product availability, condition, price and delivery arrangements directly before making payment.',
                    ],
                    [
                        'category' => 'promotions',
                        'question' => 'How can I promote my product?',
                        'answer' => 'Open your seller dashboard and select the promotion option for an eligible listing. Depending on the available promotion packages, you may pay using reward points or M-Pesa.',
                    ],
                    [
                        'category' => 'promotions',
                        'question' => 'Can I use referral points to promote a product?',
                        'answer' => 'If your account has enough eligible reward points, you can redeem them for available promotion packages. The points required depend on the package.',
                    ],
                    [
                        'category' => 'referrals',
                        'question' => 'How does the referral programme work?',
                        'answer' => 'Share your referral code with friends. When someone registers through your referral and meets the programme requirements, you may receive reward points.',
                    ],
                    [
                        'category' => 'safety',
                        'question' => 'How do I report a suspicious product or seller?',
                        'answer' => 'Use the report option on the relevant product or seller profile and provide a clear explanation. Our team can review the report and take appropriate action.',
                    ],
                    [
                        'category' => 'safety',
                        'question' => 'How can I stay safe when buying?',
                        'answer' => 'Review the listing carefully, ask the seller questions, verify the product before paying and be cautious of requests for advance payments or unusually attractive offers.',
                    ],
                    [
                        'category' => 'other',
                        'question' => 'What if my question is not answered here?',
                        'answer' => 'Contact our support team using the Contact Support form. Include enough detail for us to understand and investigate your issue.',
                    ],
                ];
            @endphp

            <div id="faqList" class="mt-10 space-y-3">
                @foreach($faqs as $faq)
                    <details
                        class="faq-item group rounded-xl border border-gray-200 bg-[#FAFAF7] px-5 py-4 transition open:border-emerald-200 open:bg-emerald-50/40"
                        data-search="{{ strtolower($faq['question'].' '.$faq['answer'].' '.$faq['category']) }}"
                    >
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-[#1C1917] marker:hidden">
                            <span>{{ $faq['question'] }}</span>
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white text-emerald-700 shadow-sm">
                                <i class="fa-solid fa-plus text-xs transition group-open:rotate-45"></i>
                            </span>
                        </summary>

                        <p class="mt-4 border-t border-gray-200 pt-4 text-sm leading-7 text-gray-600">
                            {{ $faq['answer'] }}
                        </p>
                    </details>
                @endforeach
            </div>

            <p id="noFaqResults" class="mt-8 hidden rounded-xl bg-gray-50 p-6 text-center text-sm text-gray-500">
                No matching help articles found. Try another search or contact our support team.
            </p>
        </div>
    </section>

    {{-- Contact support CTA --}}
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-emerald-800 px-6 py-10 sm:px-10 lg:flex lg:items-center lg:justify-between lg:px-14">
            <div class="absolute -right-10 -top-20 h-64 w-64 rounded-full border-[30px] border-white/10"></div>

            <div class="relative max-w-2xl">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-400 text-emerald-950">
                    <i class="fa-solid fa-headset text-xl"></i>
                </div>

                <h2 class="mt-5 text-2xl font-bold text-white sm:text-3xl">
                    Still need help?
                </h2>

                <p class="mt-3 text-sm leading-7 text-emerald-100">
                    Our support team is ready to assist. Send us a message and we'll get back to you using the email address you provide.
                </p>
            </div>

            <div class="relative mt-8 flex flex-col gap-3 sm:flex-row lg:mt-0">
                <a href="{{ route('support.create') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-amber-400 px-6 py-3.5 text-sm font-bold text-emerald-950 transition hover:bg-amber-300">
                    <i class="fa-solid fa-paper-plane"></i>
                    Contact Support
                </a>

                @auth
                    <a href="{{ route('support.tickets') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/30 px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-white/10">
                        <i class="fa-solid fa-ticket"></i>
                        My Tickets
                    </a>
                @endauth
            </div>
        </div>
    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('helpSearch');
    const faqItems = document.querySelectorAll('.faq-item');
    const noResults = document.getElementById('noFaqResults');

    if (!searchInput) return;

    searchInput.addEventListener('input', function () {
        const searchTerm = this.value.trim().toLowerCase();
        let visibleCount = 0;

        faqItems.forEach(function (item) {
            const searchableText = item.dataset.search || '';
            const matches = searchableText.includes(searchTerm);

            item.classList.toggle('hidden', !matches);

            if (matches) visibleCount++;
        });

        noResults.classList.toggle('hidden', visibleCount > 0);
    });

    searchInput.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            document.getElementById('faqSection').scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
});
</script>
@endsection
