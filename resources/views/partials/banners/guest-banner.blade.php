
@php
    $slides = [
        [
            'eyebrow' => 'WELCOME TO CANDELIVER',
            'title' => 'Everything you need, <span class="text-emerald-300">all in one marketplace.</span>',
            'description' => 'Discover amazing products, compare options and connect directly with sellers. Your next great find is just a click away.',
            'primary_text' => 'Explore Marketplace',
            'primary_url' => url('/products'),
            'secondary_text' => 'Create Free Account',
            'secondary_url' => route('register'),
            'image' => 'https://images.unsplash.com/photo-1607082349566-187342175e2f?auto=format&fit=crop&w=1100&q=85',
            'image_alt' => 'Shopping bags and online shopping products',
            'image_label' => 'Your marketplace, your choice',
            'accent' => 'emerald',
        ],
        [
            'eyebrow' => 'DISCOVER SOMETHING NEW',
            'title' => 'Great finds. <span class="text-amber-300">Amazing possibilities.</span>',
            'description' => 'From fashion and electronics to everyday essentials, explore products from sellers offering what you are looking for.',
            'primary_text' => 'Discover Products',
            'primary_url' => url('/products'),
            'secondary_text' => 'Join CanDeliver',
            'secondary_url' => route('register'),
            'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1100&q=85',
            'image_alt' => 'Modern retail shopping experience',
            'image_label' => 'Find what you love',
            'accent' => 'amber',
        ],
        [
            'eyebrow' => 'HAVE SOMETHING TO SELL?',
            'title' => 'Turn your products into <span class="text-emerald-300">new opportunities.</span>',
            'description' => 'Reach more customers, showcase your products and grow your business with CanDeliver.',
            'primary_text' => 'Start Selling Today',
            'primary_url' => route('register'),
            'secondary_text' => 'Browse Marketplace',
            'secondary_url' => url('/products'),
            'image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1100&q=85',
            'image_alt' => 'Small business owner managing online sales',
            'image_label' => 'Your business deserves to grow',
            'accent' => 'emerald',
        ],
    ];
@endphp

<section
    class="guest-hero relative isolate overflow-hidden bg-[#102D25] text-white"
    data-guest-carousel
    aria-label="CanDeliver marketplace highlights"
>
    {{-- Decorative background --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute -left-32 -top-32 h-96 w-96 rounded-full bg-emerald-500/10 blur-3xl"></div>
        <div class="absolute -bottom-40 right-0 h-96 w-96 rounded-full bg-amber-400/10 blur-3xl"></div>
        <div class="absolute inset-0 opacity-[0.04]"
             style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 24px 24px;">
        </div>
    </div>

    <div class="relative mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:py-16">

        {{-- Top trust message --}}
        <div class="mb-7 flex flex-wrap items-center justify-between gap-3">
            <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2">
                <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-400"></span>
                <span class="text-xs font-semibold tracking-wider text-emerald-100">
                    YOUR MARKETPLACE. YOUR CHOICE.
                </span>
            </div>

            <div class="hidden items-center gap-2 text-sm text-emerald-100/80 sm:flex">
                <i class="fa-solid fa-store text-emerald-300"></i>
                Discover products from local sellers
            </div>
        </div>

        {{-- Slides --}}
        <div class="relative" data-carousel-track aria-live="polite">
            @foreach($slides as $index => $slide)
                <article
                    class="guest-slide grid items-center gap-9 lg:grid-cols-2 lg:gap-14
                    {{ $index === 0 ? 'is-active' : '' }}"
                    data-slide="{{ $index }}"
                    aria-hidden="{{ $index === 0 ? 'false' : 'true' }}"
                    {{ $index !== 0 ? 'inert' : '' }}
                >

                    {{-- Text content --}}
                    <div class="relative z-10 order-2 lg:order-1">

                        <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-bold uppercase tracking-widest text-emerald-200">
                            <i class="fa-solid fa-sparkles"></i>
                            {{ $slide['eyebrow'] }}
                        </div>

                        <h1 class="max-w-2xl text-4xl font-extrabold leading-[1.13] tracking-tight sm:text-5xl lg:text-6xl">
                            {!! $slide['title'] !!}
                        </h1>

                        <p class="mt-6 max-w-xl text-base leading-8 text-emerald-50/75 sm:text-lg">
                            {{ $slide['description'] }}
                        </p>

                        {{-- Conversion buttons --}}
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

                        {{-- Value propositions --}}
                        <div class="mt-9 flex flex-wrap gap-x-6 gap-y-3 text-xs font-medium text-emerald-100/80 sm:text-sm">
                            <span class="inline-flex items-center gap-2">
                                <i class="fa-solid fa-circle-check text-emerald-400"></i>
                                Easy product discovery
                            </span>
                            <span class="inline-flex items-center gap-2">
                                <i class="fa-solid fa-circle-check text-emerald-400"></i>
                                Connect with sellers
                            </span>
                        </div>
                    </div>

                    {{-- Image --}}
                    <div class="relative order-1 mx-auto w-full max-w-lg lg:order-2 lg:max-w-none">
                        <div class="absolute -inset-3 rotate-3 rounded-[2rem] bg-gradient-to-br from-emerald-400/30 to-amber-300/20 blur-sm"></div>

                        <div class="relative overflow-hidden rounded-[1.75rem] border border-white/15 bg-white/10 shadow-2xl">
                            <img
                                src="{{ $slide['image'] }}"
                                alt="{{ $slide['image_alt'] }}"
                                class="h-64 w-full object-cover sm:h-80 lg:h-[430px]"
                                loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                                @if($index === 0) fetchpriority="high" @endif
                            >

                            <div class="absolute inset-0 bg-gradient-to-t from-[#102D25]/80 via-transparent to-transparent"></div>

                            <div class="absolute bottom-5 left-5 right-5 flex items-end justify-between gap-3">
                                <div>
                                    <p class="text-xs font-medium uppercase tracking-widest text-emerald-200">
                                        CANDELIVER MARKETPLACE
                                    </p>
                                    <p class="mt-1 text-lg font-bold text-white sm:text-xl">
                                        {{ $slide['image_label'] }}
                                    </p>
                                </div>
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-emerald-500 text-white shadow-lg">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </div>
                            </div>
                        </div>

                        {{-- Floating shopping badge --}}
                        <div class="absolute -bottom-5 -left-3 hidden items-center gap-3 rounded-2xl border border-gray-100 bg-white p-3 text-gray-900 shadow-xl sm:flex lg:-left-7">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                                <i class="fa-solid fa-bag-shopping text-lg"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold">Start exploring</p>
                                <p class="text-xs text-gray-500">Your next find awaits</p>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Carousel controls --}}
        <div class="mt-12 flex items-center justify-between gap-4 border-t border-white/10 pt-6">

            <div class="flex items-center gap-2" role="group" aria-label="Choose promotional slide">
                @foreach($slides as $index => $slide)
                    <button
                        type="button"
                        data-slide-indicator="{{ $index }}"
                        aria-label="Go to slide {{ $index + 1 }}"
                        aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                        class="guest-indicator h-2 rounded-full bg-white/30 transition-all duration-300 {{ $index === 0 ? 'is-active w-9 bg-emerald-400' : 'w-2' }}"
                    ></button>
                @endforeach
            </div>

            <div class="flex items-center gap-4">
                <span class="hidden text-xs font-medium text-white/50 sm:inline">
                    DISCOVER MORE ON CANDELIVER
                </span>

                <button type="button"
                        data-carousel-prev
                        aria-label="Previous slide"
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-white/20 text-white transition hover:border-emerald-400 hover:bg-emerald-500">
                    <i class="fa-solid fa-arrow-left"></i>
                </button>

                <button type="button"
                        data-carousel-next
                        aria-label="Next slide"
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-white/20 text-white transition hover:border-emerald-400 hover:bg-emerald-500">
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

                <button type="button"
                        data-carousel-pause
                        aria-label="Pause automatic slideshow"
                        aria-pressed="false"
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-white/20 text-white transition hover:bg-white/10">
                    <i class="fa-solid fa-pause"></i>
                </button>
            </div>
        </div>
    </div>
</section>

<style>
    .guest-slide {
        display: none;
        animation: guestSlideIn .65s ease both;
    }

    .guest-slide.is-active {
        display: grid;
    }

    .guest-indicator.is-active {
        width: 2.25rem;
        background-color: #34d399;
    }

    @keyframes guestSlideIn {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .guest-slide {
            animation: none !important;
        }

        .guest-indicator,
        .guest-slide * {
            scroll-behavior: auto !important;
            transition-duration: 0.01ms !important;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-guest-carousel]').forEach(function (carousel) {
        if (carousel.dataset.initialized === 'true') return;

        carousel.dataset.initialized = 'true';

        const slides = Array.from(carousel.querySelectorAll('[data-slide]'));
        const indicators = Array.from(carousel.querySelectorAll('[data-slide-indicator]'));
        const previous = carousel.querySelector('[data-carousel-prev]');
        const next = carousel.querySelector('[data-carousel-next]');
        const pauseButton = carousel.querySelector('[data-carousel-pause]');

        if (!slides.length) return;

        let currentIndex = 0;
        let timer = null;
        let paused = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const interval = 6000;

        function renderSlide(index) {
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
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        function startTimer() {
            stopTimer();

            if (!paused && !document.hidden) {
                timer = setInterval(() => {
                    renderSlide(currentIndex + 1);
                }, interval);
            }
        }

        function updatePauseButton() {
            pauseButton.setAttribute('aria-pressed', String(paused));
            pauseButton.setAttribute(
                'aria-label',
                paused ? 'Resume automatic slideshow' : 'Pause automatic slideshow'
            );

            pauseButton.innerHTML = paused
                ? '<i class="fa-solid fa-play"></i>'
                : '<i class="fa-solid fa-pause"></i>';
        }

        function goTo(index) {
            renderSlide(index);
            startTimer();
        }

        previous.addEventListener('click', () => goTo(currentIndex - 1));
        next.addEventListener('click', () => goTo(currentIndex + 1));

        indicators.forEach((indicator) => {
            indicator.addEventListener('click', () => {
                goTo(Number(indicator.dataset.slideIndicator));
            });
        });

        pauseButton.addEventListener('click', () => {
            paused = !paused;
            updatePauseButton();
            startTimer();
        });

        carousel.addEventListener('mouseenter', stopTimer);
        carousel.addEventListener('mouseleave', startTimer);

        carousel.addEventListener('focusin', stopTimer);
        carousel.addEventListener('focusout', (event) => {
            if (!carousel.contains(event.relatedTarget)) {
                startTimer();
            }
        });

        document.addEventListener('visibilitychange', startTimer);

        // Touch swipe support
        let touchStartX = 0;

        carousel.addEventListener('touchstart', (event) => {
            touchStartX = event.changedTouches[0].clientX;
        }, { passive: true });

        carousel.addEventListener('touchend', (event) => {
            const difference = event.changedTouches[0].clientX - touchStartX;

            if (Math.abs(difference) > 50) {
                goTo(difference < 0 ? currentIndex + 1 : currentIndex - 1);
            }
        }, { passive: true });

        updatePauseButton();
        startTimer();
    });
});
</script>
