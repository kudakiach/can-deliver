<section class="relative overflow-hidden bg-emerald-950">

    <div class="absolute inset-0 opacity-20">
        <div class="absolute -right-20 -top-20 w-96 h-96 bg-emerald-400 rounded-full blur-3xl"></div>
        <div class="absolute -left-20 bottom-0 w-80 h-80 bg-amber-400 rounded-full blur-3xl"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 lg:px-8
                py-16 md:py-24">

        <div class="grid md:grid-cols-2 gap-10 items-center">

            <div class="text-white">

                <span class="inline-flex items-center gap-2
                             bg-white/10 border border-white/20
                             rounded-full px-4 py-2 text-sm mb-6">
                    <i class="fa-solid fa-sparkles text-amber-400"></i>
                    Discover. Connect. Shop.
                </span>

                <h1 class="text-4xl md:text-6xl font-extrabold
                           leading-tight mb-6">
                    Find what you love.
                    <span class="text-amber-400">Connect with sellers.</span>
                </h1>

                <p class="text-emerald-100 text-lg leading-8 mb-8 max-w-xl">
                    Explore amazing products from sellers around you.
                    Discover great deals, compare your options and
                    connect directly with the people selling them.
                </p>

                <!-- HERO SEARCH -->
               
                    

                    
                        <button type="submit"
                            class="bg-amber-500 hover:bg-amber-800
                                   text-emerald w-64 rounded-xl px-6 py-5
                                   font-semibold text-2xl">
                            Start Selling
                        </button>

                       
                    </a>

               

                <div class="flex flex-wrap gap-5 mt-6 text-sm text-emerald-100">
                    <span><i class="fa-solid fa-circle-check text-amber-400 mr-2"></i>Discover great deals</span>
                    <span><i class="fa-solid fa-circle-check text-amber-400 mr-2"></i>Contact sellers directly</span>
                </div>

            </div>


            <!-- HERO IMAGE -->
            <div class="relative hidden md:block">

                <div class="rounded-3xl overflow-hidden shadow-2xl
                            border-4 border-white/10 rotate-1">

                    <img <a href="{{route('customer.create')}}">src="{{ asset('images/marketplace-hero.jpg') }}"
                         alt="Discover products on CanDeliver"
                         class="w-full h-[390px] object-cover">

                </div>

                <div class="absolute -bottom-6 -left-6 bg-white
                            rounded-2xl shadow-xl p-5 max-w-xs">

                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-amber-100 rounded-xl
                                    flex items-center justify-center">
                            <i class="fa-solid fa-bag-shopping
                                      text-amber-600 text-xl"></i>
                        </div>

                        <div>
                            <p class="font-bold text-gray-900">
                                Something for everyone
                            </p>
                            <p class="text-xs text-gray-500">
                                Start exploring today
                            </p>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
</section>
