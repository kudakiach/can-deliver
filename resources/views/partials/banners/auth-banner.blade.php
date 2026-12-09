
@php
    $user = auth()->user();

    $isSeller = $user->hasRole('seller');

    // Use existing marketplace routes where available.
    $productsUrl = \Illuminate\Support\Facades\Route::has('customer.products.index')
        ? route('customer.products.index')
        : url('/products');

    $sellerCreateUrl = \Illuminate\Support\Facades\Route::has('seller.products.create')
        ? route('seller.products.create')
        : url('/seller/products/create');

    $sellerProductsUrl = \Illuminate\Support\Facades\Route::has('seller.products.index')
        ? route('seller.products.index')
        : url('/seller/products');

    $referralUrl = \Illuminate\Support\Facades\Route::has('customer.referrals.index')
        ? route('customer.referrals.index')
        : (\Illuminate\Support\Facades\Route::has('referrals.index')
            ? route('referrals.index')
            : url('/referrals'));

    $slides = [];

    // Slide 1: Product discovery (all authenticated users)
    $slides[] = [
        'eyebrow' => 'YOUR MARKETPLACE IS WAITING',
        'title' => 'Discover something <span class="text-emerald-300">worth finding.</span>',
        'description' => 'Explore fresh listings, discover exciting products and connect with sellers offering exactly what you need.',
        'primary_text' => 'Explore Products',
        'primary_url' => $productsUrl,
        'secondary_text' => 'Discover Categories',
        'secondary_url' => $productsUrl,
        'image' => 'https://images.unsplash.com/photo-1607082349566-187342175e2f?auto=format&fit=crop&w=1100&q=85',
        'image_alt' => 'Shopping and product discovery',
        'image_label' => 'Find your next favourite',
        'theme' => 'emerald',
    ];

    // Slide 2: Referral programme
    $slides[] = [
        'eyebrow' => 'SHARE THE EXPERIENCE',
        'title' => 'Invite friends. <span class="text-amber-300">Earn rewards.</span>',
        'description' => 'Good finds are better when shared. Invite friends to CanDeliver and earn reward points when they join and qualify.',
        'primary_text' => 'Invite Friends',
        'primary_url' => $referralUrl,
        'secondary_text' => 'Browse Marketplace',
        'secondary_url' => $productsUrl,
        'image' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1100&q=85',
        'image_alt' => 'Friends sharing experiences',
        'image_label' => 'Share more. Earn more.',
        'theme' => 'amber',
    ];

    // Slide 3: Seller promotion
    if ($isSeller) {
        $slides[] = [
            'eyebrow' => 'GROW YOUR BUSINESS',
            'title' => 'More visibility. <span class="text-emerald-300">More opportunities.</span>',
            'description' => 'Give your products the attention they deserve. Add new listings and promote your products to reach more potential customers.',
            'primary_text' => 'Add a Product',
            'primary_url' => $sellerCreateUrl,
            'secondary_text' => 'Manage Products',
            'secondary_url' => $sellerProductsUrl,
            'image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1100&q=85',
            'image_alt' => 'Small business owner managing online sales',
            'image_label' => 'Take your business further',
            'theme' => 'emerald',
        ];
    } else {
        $slides[] = [
            'eyebrow' => 'BECOME A SELLER',
            'title' => 'Have something to sell? <span class="text-amber-300">Start here.</span>',
            'description' => 'Turn your products into opportunities. Create your seller profile, list your products and connect with potential customers.',
            'primary_text' => 'Start Selling',
            'primary_url' => url('/seller/register'),
            'secondary_text' => 'Explore Products',
            'secondary_url' => $productsUrl,
            'image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1100&q=85',
            'image_alt' => 'Small business owner managing online sales',
            'image_label' => 'Your business deserves to grow',
            'theme' => 'amber',
        ];
    }
@endphp

<section
    class="auth-hero relative isolate overflow-hidden bg-[#102D25] text-white"
    data-auth-carousel
    aria-label="Personalized marketplace promotions"
>
    {{-- Decorative background --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute -left-32 -top-32 h-96 w-96 rounded-full bg-emerald-500/15 blur-3xl"></div>
        <div class="absolute -bottom-40 right-0 h-96 w-96 rounded-full bg-amber-400/10 blur-3xl"></div>
        <div class="absolute inset-0 opacity-[0.035]"
             style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 24px 24px;">
        </div>
    </div>

    <div class="relative mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8 lg:py-14">

        {{-- Welcome header --}}
        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">

            <div>
                <div class="mb-2 flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-emerald-300">
                    <i class="fa-solid fa-circle-check"></i>
                    YOUR CANDELIVER EXPERIENCE
                </div>

                <h2 class="text-xl font-bold sm:text-2xl">
                    Welcome back, {{ $user->name }}!
                </h2>

                <p class="mt-1 text-sm text-emerald-100/70">
                    {{ $isSeller
                        ? 'Your business journey continues. Let’s make today count.'
                        : 'There is always something new waiting to be discovered.' }}
                </p>
            </div>

            <a href="{{ $productsUrl }}"
               class="hidden items-center gap-2 rounded-full border border-white/20 bg-white/5 px-4 py-2 text-xs font-semibold text-white transition hover:bg-white/15 sm:inline-flex">
                <i class="fa-solid fa-compass text-emerald-300"></i>
                Explore marketplace
            </a>
        </div>

        {{-- Carousel --}}
        <div class="relative" data-auth-track>

            <div class="auth-slides">

                @foreach($slides as $index => $slide)
                    <article
                        class="auth-slide {{ $index === 0 ? 'is-active' : '' }}"
                        data-auth-slide="{{ $index }}"
                        aria-hidden="{{ $index === 0 ? 'false' : 'true' }}"
                        @if($index !== 0) inert @endif
                    >
                        <div class="grid items-center gap-8 lg:grid-cols-2 lg:gap-14">

                            {{-- Text --}}
                            <div class="order-2 relative z-10 lg:order-1">

                                <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-2 text-xs font-bold tracking-widest text-emerald-200">
                                    <i class="fa-solid fa-sparkles"></i>
                                    {{ $slide['eyebrow'] }}
                                </div>

                                <h2 class="max-w-2xl text-4xl font-extrabold leading-[1.12] tracking-tight sm:text-5xl lg:text-[3.5rem]">
                                    {!! $slide['title'] !!}
                                </h2>

                                <p class="mt-5 max-w-xl text-base leading-8 text-emerald-50/75 sm:text-lg">
                                    {{ $slide['description'] }}
                                </p>

                                {{-- Actions --}}
                                <div class="mt-8 flex flex-col gap-3 sm:flex-row">

                                    <a href="{{ $slide['primary_url'] }}"
                                       class="inline-flex min-h-12 items-center justify-center gap-3 rounded-xl bg-emerald-500 px-7 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-950/20 transition duration-300 hover:-translate-y-1 hover:bg-emerald-400 focus:outline-none focus:ring-4 focus:ring-emerald-300/40">
                                        {{ $slide['primary_text'] }}
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>

                                    <a href="{{ $slide['secondary_url'] }}"
                                       class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl border border-white/25 bg-white/5 px-7 py-3.5 text-sm font-bold text-white transition duration-300 hover:bg-white/15 focus:outline-none focus:ring-4 focus:ring-white/20">
                                        {{ $slide['secondary_text'] }}
                                        <i class="fa-solid fa-chevron-right text-xs"></i>
                                    </a>
                                </div>

                                {{-- Trust indicators --}}
                                <div class="mt-8 flex flex-wrap gap-x-5 gap-y-3 text-xs font-medium text-emerald-100/75">
                                    <span class="flex items-center gap-2">
                                        <i class="fa-solid fa-check-circle text-emerald-400"></i>
                                        Discover products
                                    </span>

                                    <span class="flex items-center gap-2">
                                        <i class="fa-solid fa-check-circle text-emerald-400"></i>
                                        Connect with sellers
                                    </span>
                                </div>

                            </div>

                            {{-- Visual --}}
                            <div class="relative order-1 mx-auto w-full max-w-lg lg:order-2 lg:max-w-none">

                                <div class="absolute -inset-3 rotate-2 rounded-[2rem] bg-gradient-to-br from-emerald-400/30 to-amber-300/20 blur-sm"></div>

                                <div class="relative overflow-hidden rounded-[1.75rem] border border-white/15 bg-white/10 shadow-2xl">

                                    <img
                                        src="{{ $slide['image'] }}"
                                        alt="{{ $slide['image_alt'] }}"
                                        class="auth-hero-image h-64 w-full object-cover sm:h-80 lg:h-[410px]"
                                        loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                                        @if($index === 0) fetchpriority="high" @endif
                                    >

                                    <div class="absolute inset-0 bg-gradient-to-t from-[#102D25]/85 via-transparent to-transparent"></div>

                                    <div class="absolute bottom-5 left-5 right-5">
                                        <p class="text-xs font-semibold tracking-widest text-emerald-200">
                                            CANDELIVER MARKETPLACE
                                        </p>

                                        <p class="mt-1 text-xl font-bold">
                                            {{ $slide['image_label'] }}
                                        </p>
                                    </div>

                                </div>

                                {{-- Floating badge --}}
                                <div class="absolute -bottom-5 -left-3 hidden items-center gap-3 rounded-2xl bg-white p-3 text-gray-900 shadow-xl sm:flex lg:-left-7">
                                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                                        <i class="fa-solid fa-bolt text-lg"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold">Make it happen</p>
                                        <p class="text-xs text-gray-500">Your next step starts here</p>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </article>
                @endforeach

            </div>
        </div>

        {{-- Carousel navigation --}}
        <div class="mt-12 flex items-center justify-between gap-4 border-t border-white/10 pt-6">

            <div class="flex items-center gap-2"
                 role="group"
                 aria-label="Select promotional slide">

                @foreach($slides as $index => $slide)
                    <button
                        type="button"
                        data-auth-indicator="{{ $index }}"
                        aria-label="Go to promotion {{ $index + 1 }}"
                        aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                        class="auth-indicator h-2 rounded-full bg-white/30 transition-all duration-500 {{ $index === 0 ? 'is-active' : '' }}"
                    ></button>
                @endforeach

            </div>

            <div class="flex items-center gap-3">

                <span class="hidden text-xs font-medium tracking-wider text-white/50 sm:inline">
                    DISCOVER MORE
                </span>

                <button type="button"
                        data-auth-prev
                        aria-label="Previous promotion"
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-white/20 transition hover:border-emerald-400 hover:bg-emerald-500">
                    <i class="fa-solid fa-arrow-left"></i>
                </button>

                <button type="button"
                        data-auth-next
                        aria-label="Next promotion"
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-white/20 transition hover:border-emerald-400 hover:bg-emerald-500">
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

                <button type="button"
                        data-auth-pause
                        aria-label="Pause automatic slideshow"
                        aria-pressed="false"
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-white/20 transition hover:bg-white/10">
                    <i class="fa-solid fa-pause"></i>
                </button>

            </div>
        </div>

    </div>
</section>

<style>
    /* Smooth carousel stacking */
    .auth-slides {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
    }

    .auth-slide {
        grid-area: 1 / 1;
        width: 100%;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transform: translate3d(24px, 0, 0) scale(.99);
        transition:
            opacity 700ms cubic-bezier(.22, 1, .36, 1),
            transform 700ms cubic-bezier(.22, 1, .36, 1),
            visibility 700ms;
    }

    .auth-slide.is-active {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translate3d(0, 0, 0) scale(1);
        z-index: 2;
    }

    .auth-slide:not(.is-active) {
        z-index: 1;
    }

    .auth-hero-image {
        transition: transform 1.2s cubic-bezier(.22, 1, .36, 1);
    }

    .auth-slide.is-active .auth-hero-image {
        transform: scale(1.035);
    }

    .auth-indicator {
        width: 9px;
    }

    .auth-indicator.is-active {
        width: 36px;
        background: #34d399;
    }

    @media (prefers-reduced-motion: reduce) {
        .auth-slide,
        .auth-hero-image,
        .auth-indicator {
            transition: none !important;
        }

        .auth-slide.is-active .auth-hero-image {
            transform: none;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('[data-auth-carousel]').forEach(function (carousel) {

        if (carousel.dataset.initialized === 'true') return;
        carousel.dataset.initialized = 'true';

        const slides = Array.from(
            carousel.querySelectorAll('[data-auth-slide]')
        );

        const indicators = Array.from(
            carousel.querySelectorAll('[data-auth-indicator]')
        );

        const prev = carousel.querySelector('[data-auth-prev]');
        const next = carousel.querySelector('[data-auth-next]');
        const pauseButton = carousel.querySelector('[data-auth-pause]');

        if (slides.length < 2) return;

        let currentIndex = 0;
        let timer = null;

        const reducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        );

        let paused = reducedMotion.matches;

        const interval = 7000;

        function showSlide(index) {

            currentIndex = (index + slides.length) % slides.length;

            slides.forEach((slide, i) => {

                const active = i === currentIndex;

                slide.classList.toggle('is-active', active);
                slide.setAttribute('aria-hidden', String(!active));

                if (active) {
                    slide.removeAttribute('inert');
                } else {
                    slide.setAttribute('inert', '');
                }

            });

            indicators.forEach((indicator, i) => {

                const active = i === currentIndex;

                indicator.classList.toggle('is-active', active);
                indicator.setAttribute('aria-current', String(active));

            });

        }

        function stopTimer() {
            clearInterval(timer);
            timer = null;
        }

        function startTimer() {

            stopTimer();

            if (paused || document.hidden) return;

            timer = setInterval(function () {
                showSlide(currentIndex + 1);
            }, interval);

        }

        function navigate(index) {
            showSlide(index);
            startTimer();
        }

        function updatePauseButton() {

            pauseButton.setAttribute(
                'aria-pressed',
                String(paused)
            );

            pauseButton.setAttribute(
                'aria-label',
                paused
                    ? 'Resume automatic slideshow'
                    : 'Pause automatic slideshow'
            );

            pauseButton.innerHTML = paused
                ? '<i class="fa-solid fa-play"></i>'
                : '<i class="fa-solid fa-pause"></i>';

        }

        prev.addEventListener('click', function () {
            navigate(currentIndex - 1);
        });

        next.addEventListener('click', function () {
            navigate(currentIndex + 1);
        });

        indicators.forEach(function (indicator) {

            indicator.addEventListener('click', function () {
                navigate(Number(indicator.dataset.authIndicator));
            });

        });

        pauseButton.addEventListener('click', function () {

            paused = !paused;

            updatePauseButton();
            startTimer();

        });

        // Pause while users interact with the banner.
        carousel.addEventListener('mouseenter', stopTimer);

        carousel.addEventListener('mouseleave', startTimer);

        carousel.addEventListener('focusin', stopTimer);

        carousel.addEventListener('focusout', function (event) {

            if (!carousel.contains(event.relatedTarget)) {
                startTimer();
            }

        });

        // Pause when browser tab is inactive.
        document.addEventListener('visibilitychange', startTimer);

        // Support swipe gestures on mobile.
        let touchStartX = 0;

        carousel.addEventListener('touchstart', function (event) {
            touchStartX = event.changedTouches[0].clientX;
        }, { passive: true });

        carousel.addEventListener('touchend', function (event) {

            const difference =
                event.changedTouches[0].clientX - touchStartX;

            if (Math.abs(difference) > 50) {
                navigate(
                    difference < 0
                        ? currentIndex + 1
                        : currentIndex - 1
                );
            }

        }, { passive: true });

        updatePauseButton();
        startTimer();

    });

});
</script>
