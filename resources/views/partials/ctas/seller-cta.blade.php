
@php
    $manageProductsUrl = \Illuminate\Support\Facades\Route::has('seller.products.index')
        ? route('seller.products.index')
        : url('/seller/products');

    $createProductUrl = \Illuminate\Support\Facades\Route::has('seller.products.create')
        ? route('seller.products.create')
        : url('/seller/products/create');

    $promotionsUrl = \Illuminate\Support\Facades\Route::has('seller.promotions.index')
        ? route('seller.promotions.index')
        : url('/seller/promotions');

    $shopUrl = \Illuminate\Support\Facades\Route::has('seller.profile.edit')
        ? route('seller.profile.edit')
        : url('/seller/profile');
@endphp

<section class="relative isolate overflow-hidden bg-emerald-950 py-16 sm:py-20">

    {{-- Decorative background --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute -left-32 top-0 h-80 w-80 rounded-full bg-emerald-500/10 blur-3xl"></div>
        <div class="absolute -bottom-40 right-0 h-96 w-96 rounded-full bg-amber-400/10 blur-3xl"></div>

        <div class="absolute inset-0 opacity-[0.04]"
             style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 24px 24%;">
        </div>
    </div>

    <div class="relative mx-auto max-w-7xl px-4 lg:px-8">

        <div class="grid items-center gap-12 lg:grid-cols-2 lg:gap-16">

            {{-- LEFT: Main CTA --}}
            <div class="text-white">

                <div class="inline-flex items-center gap-2 rounded-full border border-amber-400/20 bg-amber-400/10 px-4 py-2 text-xs font-bold tracking-widest text-amber-400">
                    <i class="fa-solid fa-chart-line"></i>
                    GROW YOUR BUSINESS
                </div>

                <h2 class="mt-6 max-w-xl text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl lg:text-5xl">
                    Your next customer could be
                    <span class="text-amber-400">one click away.</span>
                </h2>

                <p class="mt-6 max-w-xl text-base leading-8 text-emerald-100/80">
                    Your business deserves more visibility. Add new products,
                    promote your listings and connect with more potential
                    customers through CanDeliver.
                </p>

                {{-- Primary actions --}}
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">

                    <a href="{{ $createProductUrl }}"
                       class="group inline-flex items-center justify-center gap-3 rounded-xl bg-amber-400 px-7 py-4 font-bold text-gray-900 shadow-lg shadow-amber-950/20 transition duration-300 hover:-translate-y-1 hover:bg-amber-300 focus:outline-none focus:ring-4 focus:ring-amber-300/30">

                        Add New Product

                        <i class="fa-solid fa-arrow-right transition-transform duration-300 group-hover:translate-x-1"></i>
                    </a>

                    <a href="{{ $promotionsUrl }}"
                       class="inline-flex items-center justify-center gap-3 rounded-xl border border-white/20 bg-white/5 px-7 py-4 font-bold text-white transition duration-300 hover:bg-white/15 focus:outline-none focus:ring-4 focus:ring-white/20">

                        <i class="fa-solid fa-bullhorn text-amber-400"></i>
                        Promote Products
                    </a>

                </div>

                {{-- Supporting message --}}
                <div class="mt-8 flex items-center gap-3 text-sm text-emerald-100/70">
                    <i class="fa-solid fa-circle-check text-emerald-400"></i>
                    <span>Manage your listings and grow at your own pace.</span>
                </div>

            </div>


            {{-- RIGHT: Business growth feature cards --}}
            <div class="relative">

                <div class="absolute -inset-4 rounded-[2rem] bg-gradient-to-br from-emerald-400/20 to-amber-400/10 blur-xl"></div>

                <div class="relative rounded-3xl border border-white/10 bg-white/10 p-4 shadow-2xl backdrop-blur-sm sm:p-7">

                    <div class="mb-6 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-emerald-300">
                                YOUR BUSINESS TOOLKIT
                            </p>
                            <h3 class="mt-2 text-xl font-bold text-white">
                                Everything you need to grow
                            </h3>
                        </div>

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-amber-400 text-emerald-950">
                            <i class="fa-solid fa-rocket text-xl"></i>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 sm:gap-4">

                        {{-- Store --}}
                        <a href="{{ $shopUrl }}"
                           class="group rounded-2xl bg-white p-5 transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700 transition group-hover:bg-emerald-600 group-hover:text-white">
                                <i class="fa-solid fa-store text-xl"></i>
                            </div>

                            <h4 class="mt-5 font-bold text-gray-900">Your Store</h4>

                            <p class="mt-2 text-xs leading-5 text-gray-500">
                                Manage and improve your seller profile.
                            </p>

                            <span class="mt-4 inline-flex items-center gap-2 text-xs font-bold text-emerald-700">
                                Manage store
                                <i class="fa-solid fa-arrow-right transition-transform group-hover:translate-x-1"></i>
                            </span>
                        </a>

                        {{-- Products --}}
                        <a href="{{ $createProductUrl }}"
                           class="group rounded-2xl bg-white p-5 transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700 transition group-hover:bg-emerald-600 group-hover:text-white">
                                <i class="fa-solid fa-camera text-xl"></i>
                            </div>

                            <h4 class="mt-5 font-bold text-gray-900">List Products</h4>

                            <p class="mt-2 text-xs leading-5 text-gray-500">
                                Showcase your products to potential customers.
                            </p>

                            <span class="mt-4 inline-flex items-center gap-2 text-xs font-bold text-emerald-700">
                                Add product
                                <i class="fa-solid fa-arrow-right transition-transform group-hover:translate-x-1"></i>
                            </span>
                        </a>

                        {{-- Promotion --}}
                        <a href="{{ $promotionsUrl }}"
                           class="group rounded-2xl bg-white p-5 transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-amber-600 transition group-hover:bg-amber-400 group-hover:text-gray-900">
                                <i class="fa-solid fa-bullhorn text-xl"></i>
                            </div>

                            <h4 class="mt-5 font-bold text-gray-900">Promote Ads</h4>

                            <p class="mt-2 text-xs leading-5 text-gray-500">
                                Give your product listings more visibility.
                            </p>

                            <span class="mt-4 inline-flex items-center gap-2 text-xs font-bold text-amber-600">
                                Explore promotions
                                <i class="fa-solid fa-arrow-right transition-transform group-hover:translate-x-1"></i>
                            </span>
                        </a>

                        {{-- Customers --}}
                        <a href="{{ $manageProductsUrl }}"
                           class="group rounded-2xl bg-white p-5 transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700 transition group-hover:bg-emerald-600 group-hover:text-white">
                                <i class="fa-solid fa-comments text-xl"></i>
                            </div>

                            <h4 class="mt-5 font-bold text-gray-900">Your Listings</h4>

                            <p class="mt-2 text-xs leading-5 text-gray-500">
                                Keep your products updated and ready for enquiries.
                            </p>

                            <span class="mt-4 inline-flex items-center gap-2 text-xs font-bold text-emerald-700">
                                Manage products
                                <i class="fa-solid fa-arrow-right transition-transform group-hover:translate-x-1"></i>
                            </span>
                        </a>

                    </div>

                    {{-- Bottom encouragement --}}
                    <div class="mt-5 flex items-center gap-3 rounded-2xl border border-white/10 bg-emerald-900/70 p-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-amber-400/15 text-amber-400">
                            <i class="fa-solid fa-lightbulb"></i>
                        </div>

                        <p class="text-xs leading-5 text-emerald-50/80">
                            <strong class="text-white">A little improvement goes a long way.</strong>
                            Keep your listings fresh and give customers more reasons to discover your products.
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </div>
</section>
