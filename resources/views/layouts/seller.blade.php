<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    
    <title>@yield('title', 'Seller Dashboard') | CanDeliver</title>

    {{-- Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#047857',
                        accent: '#F59E0B',
                        soft: '#D1FAE5',
                        background: '#FAFAF7',
                        ink: '#1C1917',
                    }
                }
            }
        }
    </script>

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


</head>

<body class="bg-[#FAFAF7] text-[#1C1917] antialiased">

    <div class="min-h-screen">

        {{-- Mobile overlay --}}
        <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-black/40 lg:hidden">
        </div>

        {{-- Sidebar --}}
        <aside id="sellerSidebar"
            class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col
                  border-r border-gray-200 bg-white transition-transform duration-300
                  lg:translate-x-0">

            {{-- Logo --}}
            <div class="flex h-20 items-center justify-between border-b border-gray-100 px-6">
                <a href="{{ route('seller.dashboard') }}" class="flex items-center gap-3">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-700 text-white">
                        <img src="{{ asset('storage/logo.png') }}" alt="logo">
                    </div>

                    <div>
                        <h1 class="text-lg font-extrabold tracking-tight text-gray-900">
                            <span class="text-primary">Can</span><span>Deliver</span>
                        </h1>
                        @if (auth()->user()->hasRole('seller'))
                            <p class="text-xs text-gray-500">Seller Centre</p>
                        @else
                            <p class="text-xs text-emerald-700">Customer Centre</p>
                        @endif

                    </div>
                </a>

                <button id="closeSidebar" class="text-gray-400 hover:text-gray-700 lg:hidden">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            {{-- Seller profile summary --}}
            <div class="mx-4 mt-5 rounded-xl bg-emerald-50 p-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-700 text-white">
                        <i class="fa-solid fa-user"></i>
                    </div>

                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold text-gray-900">
                            {{ auth()->user()->name }}
                        </p>
                        @if (auth()->user()->hasRole('seller'))
                            <p class="text-xs text-emerald-700">Seller</p>
                        @else
                            <p class="text-xs text-emerald-700">Customer</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 space-y-1 overflow-y-auto px-4 py-6">

                <p class="mb-3 px-3 text-xs font-bold uppercase tracking-wider text-gray-400">
                    Overview
                </p>


                @if (!auth()->user()->hasRole('seller'))
                    <a href="{{ route('customer.create') }}"
                        class="flex btn btn-lg items-center gap-3 bg-emerald-600 rounded-xl px-3 py-3 text-xlfont-medium
                        text-gray-50 hover:bg-emerald-500 font-bold hover:text-gray-100">
                        <i class="fa-solid fa-plus-circle w-5 text-center"></i>
                        Start Selling
                    </a>
                @else
                    <a href="{{ Route::has('seller.dashboard') ? route('seller.dashboard') : '#' }}"
                        class="flex btn btn-lg items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium
               {{ request()->routeIs('seller.dashboard')
                   ? 'bg-emerald-50 text-emerald-800'
                   : 'text-gray-600 hover:bg-gray-50 hover:text-emerald-700' }}">
                        <i class="fa-solid fa-gauge-high w-5 text-center"></i>
                        Dashboard
                    </a>

                    <p class="mb-3 mt-7 px-3 text-xs font-bold uppercase tracking-wider text-gray-400">
                        Manage Listings
                    </p>
                    <a href="{{ route('seller.products.index') }}"
                        class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium
                    {{ request()->routeIs('seller.products.*')
                        ? 'bg-emerald-50 text-emerald-800'
                        : 'text-gray-600 hover:bg-gray-50 hover:text-emerald-700' }}">
                        <i class="fa-solid fa-box w-5 text-center"></i>
                        My Products
                    </a>

                    <a href="{{ route('seller.products.create') }}"
                        class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium
                            text-gray-600 hover:bg-gray-50 hover:text-emerald-700">
                        <i class="fa-solid fa-plus-circle w-5 text-center"></i>
                        Add New Product
                    </a>
                @endif


                <a href="{{ route('customer.reports.index') }}"
                    class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium
                      text-gray-600 hover:bg-gray-50 hover:text-emerald-700">
                    <i class="fa-solid fa-plus-circle w-5 text-center"></i>
                    my reports
                </a>

                <a href="{{ route('referrals.index') }}"
                    class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium
                      text-gray-600 hover:bg-gray-50 hover:text-emerald-700">
                    <i class="fa-solid fa-plus-circle w-5 text-center"></i>
                    My Referrals
                </a>

                <p class="mb-3 mt-7 px-3 text-xs font-bold uppercase tracking-wider text-gray-400">
                    Account
                </p>

                <a href="{{ Route::has('seller.profile.edit') ? route('seller.profile.edit') : '#' }}"
                    class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-emerald-700">
                    <i class="fa-solid fa-user-gear w-5 text-center"></i>
                    My Profile
                </a>

                <a href="{{ Route::has('seller.settings') ? route('seller.settings') : '#' }}"
                    class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-emerald-700">
                    <i class="fa-solid fa-gear w-5 text-center"></i>
                    Settings
                </a>

            </nav>

            {{-- Sidebar footer --}}
            <div class="border-t border-gray-100 p-4">
                <div class="mb-4 rounded-xl bg-amber-50 p-3">

                    @if (auth()->user()->hasRole('seller'))
                        <div class="flex items-center gap-2 text-amber-700">
                            <i class="fa-solid fa-lightbulb"></i>
                            <span class="text-xs font-bold">Seller tip</span>
                        </div>

                        <p class="mt-1 text-xs leading-relaxed text-amber-800">
                            Use clear product photos and detailed descriptions to attract more buyers.
                        </p>
                    @else
                        <div class="flex items-center gap-2 text-amber-700">
                            <i class="fa-solid fa-lightbulb"></i>
                            <span class="text-xs font-bold">Buyer tip</span>
                        </div>

                        <p class="mt-1 text-xs leading-relaxed text-amber-800">
                            Avoid Paying Without Physically meeting the seller in a safe and secure place.
                        </p>
                    @endif

                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="flex w-full items-center gap-3 rounded-xl px-3 py-3
                               text-sm font-medium text-red-600 transition hover:bg-red-50">
                        <i class="fa-solid fa-right-from-bracket w-5 text-center"></i>
                        Sign Out
                    </button>
                </form>
            </div>

        </aside>

        {{-- Main area --}}
        <div class="min-h-screen lg:pl-72">

            {{-- Topbar --}}
            <header
                class="sticky top-0 z-30 flex h-20 items-center justify-between
                       border-b border-gray-200 bg-white/95 px-4 backdrop-blur
                       sm:px-6 lg:px-8">

                <div class="flex items-center gap-4">

                    <button id="openSidebar"
                        class="flex h-10 w-10 items-center justify-center rounded-lg
                               text-gray-600 hover:bg-gray-100 lg:hidden">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>

                    @if (auth()->user()->hasRole('seller'))
                        <div>
                            <h2 class="text-lg font-bold text-gray-900">
                                @yield('page-heading', 'Seller Dashboard')
                            </h2>
                            <p class="hidden text-xs text-gray-500 sm:block">
                                Manage your CanDeliver listings.
                            </p>
                        </div>
                    @else
                        <div>
                            <h2 class="text-lg font-bold text-gray-900">
                                @yield('page-heading', 'Customer Dashboard')
                            </h2>
                            <p class="hidden text-xs text-gray-500 sm:block">
                                Manage your Reports and Messages.
                            </p>
                        </div>
                    @endif


                </div>

                <div class="flex items-center gap-3">

                    <a href="{{ route('customer.create') }}" target="_blank"
                        class="hidden btn btn-lg bg-emerald-600 items-center gap-2 rounded-xl border border-gray-200
                          px-4 py-2.5 text-lg  font-semibold text-gray-50
                          transition hover:bg-emerald-500 sm:inline-flex">

                        Start Selling
                    </a>

                    {{-- View CanDeliver --}}
                    <a href="{{ url('/') }}" target="_blank"
                        class="hidden items-center gap-2 rounded-xl border border-gray-200
                          px-4 py-2.5 text-sm font-semibold text-gray-700
                          transition hover:bg-gray-50 sm:inline-flex">
                        <i class="fa-solid fa-globe text-emerald-700"></i>
                        View CanDeliver
                    </a>

                    {{-- Profile --}}
                    <div class="flex items-center gap-2 border-l border-gray-200 pl-3">
                        <div class="hidden text-right sm:block">
                            <p class="max-w-36 truncate text-sm font-semibold text-gray-800">
                                {{ auth()->user()->name }}
                            </p>

                            @if (auth()->user()->hasRole('seller'))
                                <p class="text-xs text-emerald-700">Seller</p>
                            @else
                                <p class="text-xs text-emerald-700">Customer</p>
                            @endif
                        </div>

                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-full
                                bg-emerald-700 font-bold text-white">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    </div>

                </div>
            </header>

            {{-- Page content --}}
            <main class="px-4 py-6 sm:px-6 lg:px-8">

                {{-- Flash messages --}}
                @if (session('success'))
                    <div class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200
                            bg-emerald-50 p-4 text-emerald-800"
                        role="alert">
                        <i class="fa-solid fa-circle-check mt-0.5"></i>
                        <p class="text-sm font-medium">{{ session('success') }}</p>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 flex items-start gap-3 rounded-xl border border-red-200
                            bg-red-50 p-4 text-red-800"
                        role="alert">
                        <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                        <p class="text-sm font-medium">{{ session('error') }}</p>
                    </div>
                @endif

                @yield('content')

            </main>

            {{-- Footer --}}
            <footer class="border-t border-gray-200 bg-white px-6 py-5">
                <div class="flex flex-col items-center justify-between gap-2 text-xs text-gray-500 sm:flex-row">
                    <p>
                        &copy; {{ date('Y') }} CanDeliver. All rights reserved.
                    </p>
                    <p>
                        Seller Centre
                    </p>
                </div>
            </footer>

        </div>
    </div>

    {{-- Mobile sidebar script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sellerSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const openButton = document.getElementById('openSidebar');
            const closeButton = document.getElementById('closeSidebar');

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }

            openButton?.addEventListener('click', openSidebar);
            closeButton?.addEventListener('click', closeSidebar);
            overlay?.addEventListener('click', closeSidebar);

            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') closeSidebar();
            });
        });
    </script>

    @stack('scripts')

</body>

</html>
