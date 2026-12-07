
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'CanDeliver Marketplace')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        body {
            background: #FAFAF7;
            color: #1C1917;
        }

        .mega-menu {
            visibility: hidden;
            opacity: 0;
            transform: translateY(10px);
            transition: all .2s ease;
            pointer-events: none;
        }

        .category-trigger:hover .mega-menu,
        .category-trigger:focus-within .mega-menu {
            visibility: visible;
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        .account-menu {
            visibility: hidden;
            opacity: 0;
            transform: translateY(8px);
            transition: all .2s ease;
            pointer-events: none;
        }

        .account-dropdown:hover .account-menu,
        .account-dropdown:focus-within .account-menu {
            visibility: visible;
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        .nav-link {
            transition: .2s ease;
        }

        .nav-link:hover {
            color: #047857;
        }

        .mobile-category {
            display: none;
        }

        .mobile-category.open {
            display: block;
        }
    </style>

    @stack('styles')
</head>

<body class="min-h-screen flex flex-col">

<!-- HEADER -->
<header class="bg-white shadow-sm sticky top-0 z-50">

    <!-- TOP HEADER -->
    <div class="max-w-7xl mx-auto px-4 lg:px-8">

        <div class="flex items-center justify-between gap-5 py-4">

            <!-- LOGO -->
            <a href="{{ route('home') }}"
               class="flex items-center gap-2 shrink-0">

                <div class="w-12 h-12 rounded-xl text-white flex items-center justify-center font-bold text-lg shrink-0">
                   <img src="{{ asset('storage/logo.png') }}" alt="logo">
                </div>

                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight">
                        <span class="text-emerald-700">Can</span>Deliver
                    </h1>
                    <p class="text-[10px] text-gray-500 tracking-wide">
                        BUY. SELL. CONNECT.
                    </p>
                </div>
            </a>


            <!-- SEARCH BAR -->
            <div class="hidden md:block flex-1 max-w-2xl">

                <form action="{{ route('products.index') }}"
                      method="GET"
                      class="flex items-center border border-gray-200
                             rounded-full overflow-hidden bg-gray-50
                             focus-within:border-emerald-600">

                    <i class="fa-solid fa-magnifying-glass text-gray-400 ml-5"></i>

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Search products, brands and categories..."
                           class="w-full bg-transparent px-4 py-3 outline-none text-sm">

                    <button type="submit"
                            class="bg-emerald-700 hover:bg-emerald-800
                                   text-white px-7 py-3 text-sm font-semibold">
                        Search
                    </button>

                </form>
            </div>


            <!-- ACCOUNT AREA -->
            <div class="flex items-center gap-5 shrink-0">

                @auth

                    <!-- WISHLIST -->
                    <a href="#"
                       class="flex flex-col items-center text-gray-600
                              hover:text-emerald-700">

                        <i class="fa-regular fa-heart text-xl"></i>
                        <span class="text-xs mt-1 hidden sm:block">
                            Favourites
                        </span>
                    </a>


                    <!-- ACCOUNT DROPDOWN -->
                    <div class="relative account-dropdown">

                        <button type="button"
                                class="flex items-center gap-2 text-gray-700
                                       hover:text-emerald-700">

                            <i class="fa-regular fa-circle-user text-2xl"></i>

                            <span class="hidden lg:block text-sm font-medium">
                                Account
                            </span>

                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </button>


                        <div class="account-menu absolute right-0 top-full pt-3 w-60">

                            <div class="bg-white rounded-xl shadow-xl
                                        border border-gray-100 overflow-hidden">

                                <div class="p-4 bg-gray-50 border-b">
                                    <p class="font-semibold text-sm">
                                        {{ auth()->user()->name }}
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ auth()->user()->email }}
                                    </p>
                                </div>

                                <a href="#"
                                   class="flex items-center gap-3 px-4 py-3
                                          text-sm hover:bg-emerald-50">
                                    <i class="fa-regular fa-user text-emerald-700"></i>
                                    My Profile
                                </a>

                                <a href="{{route('referrals.index')}}"
                                   class="flex items-center gap-3 px-4 py-3
                                          text-sm hover:bg-emerald-50">
                                    <i class="fa-regular fa-heart text-emerald-700"></i>
                                    My Referrals
                                </a>

                                <a href="{{ route('customer.reports.index') }}"
                                   class="flex items-center gap-3 px-4 py-3
                                          text-sm hover:bg-emerald-50">
                                    <i class="fa-solid fa-gauge text-emerald-700"></i>
                                    My reports
                                </a>

                                <div class="border-t"></div>

                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="w-full flex items-center gap-3
                                                   px-4 py-3 text-sm text-red-600
                                                   hover:bg-red-50">
                                        <i class="fa-solid fa-right-from-bracket"></i>
                                        Logout
                                    </button>
                                </form>

                            </div>
                        </div>
                    </div>

                @else

                    <!-- GUEST ACCOUNT LINKS -->
                    <a href="{{ route('login') }}"
                       class="hidden sm:flex items-center gap-2 text-sm
                              font-semibold text-gray-700 hover:text-emerald-700">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="hidden sm:flex items-center gap-2 bg-emerald-700
                              text-white rounded-full px-5 py-2.5 text-sm
                              font-semibold hover:bg-emerald-800">
                        <i class="fa-solid fa-user-plus"></i>
                        Register
                    </a>

                    <a href=""
                       class="hidden xl:flex items-center gap-2 text-gray-600
                              hover:text-emerald-700 text-sm">
                        <i class="fa-regular fa-circle-question text-lg"></i>
                        Help
                    </a>

                @endauth


                <!-- MOBILE MENU BUTTON -->
                <button id="mobileToggle"
                        class="lg:hidden text-xl text-gray-700"
                        aria-label="Open navigation">
                    <i class="fa-solid fa-bars"></i>
                </button>

            </div>
        </div>


        <!-- MOBILE SEARCH -->
        <div class="md:hidden pb-4">
            <form action="{{ route('products.index') }}"
                  method="GET"
                  class="flex items-center bg-gray-100 rounded-full px-4">

                <i class="fa-solid fa-magnifying-glass text-gray-400"></i>

                <input type="text"
                       name="search"
                       placeholder="Search products..."
                       class="w-full bg-transparent px-3 py-3 outline-none text-sm">

                <button type="submit" class="text-emerald-700">
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>
        </div>

    </div>


    <!-- MAIN NAVIGATION: SIX SECTIONS -->
    <nav class="border-t border-gray-100">

        <div class="max-w-7xl mx-auto px-4 lg:px-8">

            <div id="desktopNavigation"
                 class="hidden lg:flex items-center gap-9 h-14">

                <!-- 1. ALL CATEGORIES MEGA MENU -->
                <div class="relative category-trigger h-full flex items-center">

                    <button type="button"
                            class="flex items-center gap-3 
                                   text-black px-5 py-3 rounded-t-lg
                                   font-semibold text-sm hover:bg-emerald-600 hover:text-white">

                        <i class="fa-solid fa-bars"></i>
                       
                       
                    </button>


                    <!-- MEGA MENU -->
                    <div class="mega-menu absolute left-0 top-full w-[850px]
                                bg-white shadow-2xl border border-gray-100
                                rounded-b-xl rounded-tr-xl z-50">

                        <div class="grid grid-cols-3 gap-6 p-6">

                            @foreach($menuCategories ?? [] as $category)

                                <div class="space-y-3">

                                    <a href="{{ route('categories.show', $category->slug) }}"
                                       class="flex items-center gap-3 font-bold
                                              text-gray-800 hover:text-emerald-700">

                                        @if($category->image)
                                            <img src="{{ asset('storage/'.$category->image) }}"
                                                 class="w-9 h-9 rounded-lg object-cover">
                                        @else
                                            <i class="fa-solid fa-layer-group
                                                      text-emerald-700"></i>
                                        @endif

                                        {{ $category->name }}
                                    </a>

                                    @if($category->children)
                                        <ul class="ml-12 space-y-2">
                                            @foreach($category->children as $subcategory)
                                                <li>
                                                    <a href="{{ route('categories.show', $subcategory->slug) }}"
                                                       class="text-sm text-gray-500
                                                              hover:text-emerald-700">
                                                        {{ $subcategory->name }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif

                                </div>

                            @endforeach

                        </div>

                        <div class="border-t bg-gray-50 px-6 py-4">
                            <a href=""
                               class="text-sm font-semibold text-emerald-700">
                                Explore all categories
                                <i class="fa-solid fa-arrow-right ml-2"></i>
                            </a>
                        </div>

                    </div>
                </div>


                <!-- 2. HOME -->
                <a href="{{ route('home') }}"
                   class="nav-link text-sm font-semibold text-emerald-700">
                    <i class="fa-solid fa-house mr-2"></i>
                    Home
                </a>


                <!-- 3. PRODUCTS -->
                <a href="{{ route('products.index') }}"
                   class="nav-link text-sm font-medium text-gray-600">
                    <i class="fa-solid fa-bag-shopping mr-2"></i>
                    All Products
                </a>


                <!-- 4. SELLERS -->
                <a href=""
                   class="nav-link text-sm font-medium text-gray-600">
                    <i class="fa-solid fa-store mr-2"></i>
                    Shops & Sellers
                </a>


                <!-- 5. PROMOTIONS -->
                <a href=""
                   class="nav-link text-sm font-medium text-gray-600">
                    <i class="fa-solid fa-tags mr-2"></i>
                    Promotions
                </a>


                <!-- 6. HELP -->
                <a href=""
                   class="nav-link text-sm font-medium text-gray-600">
                    <i class="fa-solid fa-headset mr-2"></i>
                    Help & Support
                </a>

            </div>


            <!-- MOBILE NAVIGATION -->
            <div id="mobileNavigation"
                 class="hidden lg:hidden py-4 space-y-2">

                <button id="mobileCategoriesToggle"
                        class="w-full flex items-center justify-between
                               px-4 py-3 bg-emerald-50 text-emerald-800
                               rounded-lg font-semibold text-sm">

                    <span>
                        <i class="fa-solid fa-bars mr-2"></i>
                      
                    </span>

                    <i class="fa-solid fa-chevron-down"></i>
                </button>

                <div id="mobileCategories" class="mobile-category pl-5 py-2">

                    @foreach($menuCategories ?? [] as $category)

                        <div class="py-2">
                            <a href=""
                               class="font-semibold text-sm text-gray-800">
                                {{ $category->name }}
                            </a>

                            @foreach($category->children ?? [] as $subcategory)
                                <a href=""
                                   class="block py-2 pl-4 text-sm text-gray-500">
                                    {{ $subcategory->name }}
                                </a>
                            @endforeach
                        </div>

                    @endforeach
                </div>

                <a href="{{ route('home') }}" class="mobile-link">
                    <i class="fa-solid fa-house"></i> Home
                </a>

                <a href="{{ route('products.index') }}" class="mobile-link">
                    <i class="fa-solid fa-bag-shopping"></i> All Products
                </a>

                <a href="" class="mobile-link">
                    <i class="fa-solid fa-store"></i> Shops & Sellers
                </a>

                <a href="" class="mobile-link">
                    <i class="fa-solid fa-tags"></i> Promotions
                </a>

                <a href="" class="mobile-link">
                    <i class="fa-solid fa-headset"></i> Help & Support
                </a>

                @guest
                    <div class="border-t pt-3 mt-3">
                        <a href="{{ route('login') }}" class="mobile-link">
                            <i class="fa-solid fa-right-to-bracket"></i> Login
                        </a>

                        <a href="{{ route('register') }}" class="mobile-link">
                            <i class="fa-solid fa-user-plus"></i> Register
                        </a>
                    </div>
                @endguest

            </div>

        </div>
    </nav>

</header>


<!-- PAGE CONTENT -->
<main class="flex-grow">

    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="bg-green-50 border border-green-200 text-green-700
                        rounded-lg p-4">
                <i class="fa-solid fa-circle-check mr-2"></i>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="bg-red-50 border border-red-200 text-red-700
                        rounded-lg p-4">
                {{ session('error') }}
            </div>
        </div>
    @endif

    @yield('content')

</main>


<!-- FOOTER -->
<footer class="bg-gray-900 text-gray-300 mt-12">

    <div class="max-w-7xl mx-auto px-4 lg:px-8 py-12">

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

            <div>
                <h2 class="text-2xl font-bold text-white mb-3">
                    CanDeliver
                </h2>
                <p class="text-sm text-gray-400 leading-6">
                    Discover products, connect with trusted sellers
                    and find what you need on CanDeliver.
                </p>
            </div>

            <div>
                <h3 class="text-white font-semibold mb-4">Quick Links</h3>
                <ul class="space-y-3 text-sm">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="#">Products</a></li>
                    <li><a href="#">Categories</a></li>
                    <li><a href="#">Sellers</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-semibold mb-4">Support</h3>
                <ul class="space-y-3 text-sm">
                    <li><a href="#">Help Centre</a></li>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-semibold mb-4">Follow Us</h3>
                <div class="flex gap-5 text-xl">
                    <a href="#"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>

        </div>

        <div class="border-t border-gray-700 mt-10 pt-6 text-center text-sm">
            &copy; {{ date('Y') }} CanDeliver. All rights reserved.
        </div>

    </div>
</footer>


<style>
    .mobile-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 15px;
        border-radius: 8px;
        color: #4B5563;
        font-size: 14px;
    }

    .mobile-link:hover {
        background: #ECFDF5;
        color: #047857;
    }
</style>


<script>
    const mobileToggle = document.getElementById('mobileToggle');
    const mobileNavigation = document.getElementById('mobileNavigation');

    mobileToggle.addEventListener('click', () => {
        mobileNavigation.classList.toggle('hidden');

        mobileToggle.innerHTML = mobileNavigation.classList.contains('hidden')
            ? '<i class="fa-solid fa-bars"></i>'
            : '<i class="fa-solid fa-xmark"></i>';
    });

    document.getElementById('mobileCategoriesToggle')
        .addEventListener('click', () => {
            document.getElementById('mobileCategories')
                .classList.toggle('open');
        });
</script>

@stack('scripts')

</body>
</html>
