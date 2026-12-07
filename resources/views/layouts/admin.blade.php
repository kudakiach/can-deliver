
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Dashboard') | CanDeliver</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#288912e1',
                        accent: '#F59E0B',
                        soft: '#D1FAE5',
                        background: '#FAFAF7',
                        ink: '#1C1917',
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family: Arial, sans-serif; }

        .sidebar {
            width: 260px;
            transition: width .25s ease, transform .25s ease;
        }

        .main-content {
            margin-left: 260px;
            transition: margin-left .25s ease;
        }

        .sidebar.collapsed { width: 78px; }
        .main-content.expanded { margin-left: 78px; }

        .sidebar.collapsed .nav-label,
        .sidebar.collapsed .brand-text,
        .sidebar.collapsed .profile-details,
        .sidebar.collapsed .section-label {
            display: none;
        }

        .sidebar.collapsed .nav-link {
            justify-content: center;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 13px;
            border-radius: 9px;
            color: #57534e;
            font-size: 14px;
            font-weight: 500;
            transition: .2s;
        }

        .nav-link:hover {
            background: #D1FAE5;
            color: 'bg-emerald-300';
        }

        .nav-link.active {
           background: #0adda1be;
            color: white;
        }

        @media(max-width: 1023px) {
            .sidebar {
                transform: translateX(-100%);
                width: 260px !important;
            }

            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0 !important;
            }

            .sidebar .nav-label,
            .sidebar .brand-text,
            .sidebar .profile-details,
            .sidebar .section-label {
                display: block !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="bg-background text-ink">

    <!-- Mobile overlay -->
    <div id="sidebarOverlay"
         class="fixed inset-0 bg-black/40 z-40 hidden lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="adminSidebar"
           class="sidebar fixed top-0 left-0 h-screen bg-white border-r border-stone-200 z-50 flex flex-col">

        <!-- Brand -->
        <div class="h-20 flex items-center justify-between px-5 border-b border-stone-100">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 overflow-hidden">

                <div class="w-12 h-12 rounded-xl text-white flex items-center justify-center font-bold text-lg shrink-0">
                   <img src="{{ asset('storage/logo.png') }}" alt="logo">
                </div>

                <div class="brand-text whitespace-nowrap">
                    <h1 class="font-bold text-ink text-lg"><span class="text-primary">Can</span><span>Deliver</span></h1>
                    <p class="text-xs text-stone-500">Administration</p>
                </div>
            </a>

            @php
    $unreadNotifications = auth()->user()
        ->unreadNotifications;
@endphp



            <button id="closeMobileSidebar"
                    class="lg:hidden text-stone-500 text-xl">
                &times;
            </button>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto px-3 py-6 space-y-6">

            <div>
                <p class="section-label text-xs uppercase tracking-wider text-stone-400 font-semibold px-3 mb-3">
                    Overview
                </p>

                <div class="space-y-1">
                    <a href="{{ route('admin.dashboard') }}"
                       class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg
          hover:bg-emerald-300 hover:text-emerald-700 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                       title="Dashboard">
                       <i class="fa-solid fa-arrow-up-right-dots"></i>
                        <span class="nav-label text-black">Dashboard</span>
                    </a>
                     
                </div>
            </div>

            <div>
                <p class="section-label text-xs uppercase tracking-wider text-stone-400 font-semibold px-3 mb-3">
                    Marketplace
                </p>

                <div class="space-y-1">

                   

                    

                    <a href="{{ route('admin.products.index') }}"
                     class="nav-link  flex items-center gap-3 px-4 py-3 rounded-lg
          hover:bg-emerald-300 hover:text-emerald-700 {{ request()->routeIs('admin.products') ? 'active' : '' }}"
                       title="Products">
                       <i class="fa-solid fa-list"></i>
                        <span class="nav-label">Products</span>
                    </a>

                    <a href="{{ url('/admin/categories') }}"
                       class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg
          hover:bg-emerald-300 hover:text-emerald-700 {{ request()->routeIs('admin.categories') ? 'active' : '' }}"
                       title="Categories">
                       <i class="fa-solid fa-layer-group"></i>
                        <span class="nav-label">Categories</span>
                    </a>

                    <a href="{{ route('admin.locations.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg
                            hover:bg-emerald-700
                            {{ request()->routeIs('admin.locations.*')
                                ? 'bg-emerald-700 text-white'
                                : 'text-gray-300' }}">

                        <i class="fas fa-map-marked-alt"></i>
                        <span>Locations</span>
                    </a>

                    <a href="{{ url('/admin/advertisements') }}"
                      class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg
                        hover:bg-emerald-300 hover:text-emerald-700">
                       <i class="fa-solid fa-rectangle-ad"></i>
                        <span class="nav-label">Advertisements</span>
                    </a>
                    <a href="{{ route('admin.promotion-packages.index') }}"
                    class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-emerald-50">
                        <i class="fa-solid fa-bullhorn"></i>
                        <span>Promotion Packages</span>
                    </a>

                </div>
            </div>

            <div>
                <p class="section-label text-xs uppercase tracking-wider text-stone-400 font-semibold px-3 mb-3">
                    Users
                </p>

                <div class="space-y-1">

                    <a href="{{ route('admin.users.index') }}"
                       class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg
          hover:bg-emerald-300 hover:text-emerald-700">
                       <i class="fa-solid fa-users"></i>
                        <span class="nav-label">Users</span>
                    </a>

                    <a href="{{ route('admin.products.index') }}"
                       class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg
          hover:bg-emerald-300 hover:text-emerald-700">
                        <i class="fa-solid fa-tag"></i>
                        <span class="nav-label">Sellers</span>
                    </a>

                    

                  

                    <a href="{{ route('admin.notifications.index') }}"
                       class="nav-link {{ request()->routeIs('admin.notifications') ? 'active' : '' }}"
                       title="Notifications">
                       <i class="fa-solid fa-bell"></i>
                        <span class="nav-label">Notifications</span>
                        
                        @if($unreadNotifications->count() > 0)
                            <span class="bg-red-500 text-white text-xs rounded-full px-2 py-1">
                                {{ $unreadNotifications->count() }}
                            </span>
                        @endif
                    </a>
                   
                     
                </div>
            </div>

            <div>
                <p class="section-label text-xs uppercase tracking-wider text-stone-400 font-semibold px-3 mb-3">
                    Management
                </p>

                <div class="space-y-1">
                    <a href="{{ route('admin.reports.index') }}"
   class="nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}"
                       title="Reports">

    <i class="fas fa-flag"></i>

    <span>Reports</span>

    @php
        $pendingReports = \App\Models\Report::where('status', 'pending')->count();
    @endphp

    @if($pendingReports > 0)
        <span class="ml-auto bg-amber-500 text-white
                     text-xs px-2 py-1 rounded-full">
            {{ $pendingReports }}
        </span>
    @endif

</a>

                    <a href="{{ url('/admin/reviews') }}"
                       class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg
          hover:bg-emerald-50 hover:text-emerald-700 {{ request()->is('admin/reviews*') ? 'active' : '' }}"
                       title="Reviews">
                        <i class="fa-solid fa-code-compare"></i>
                        <span class="nav-label">Reviews</span>
                    </a>
                    <a href="{{ route('admin.referrals.index') }}"
   class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl
          hover:bg-emerald-50 hover:text-[#047857]
          {{ request()->routeIs('admin.referrals.*')
              ? ''
              : 'text-stone-600' }}">

    <i class="fa-solid fa-users"></i>
    <span>Referral Management</span>
</a>

                    <a href="{{ url('/admin/settings') }}"
                       class="nav-link  {{ request()->is('admin/settings*') ? 'active' : '' }}"
                       title="Settings">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                        <span class="nav-label">Settings</span>
                    </a>
                </div>
            </div>

        </nav>

        <!-- Admin profile -->
        <div class="border-t border-stone-100 p-4">
            <div class="flex items-center gap-3 overflow-hidden">
                <div class="w-10 h-10 rounded-full bg-soft text-primary flex items-center justify-center font-bold shrink-0">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>

                <div class="profile-details min-w-0 flex-1">
                    <p class="text-sm font-semibold truncate">
                        {{ auth()->user()->name ?? 'Administrator' }}
                    </p>
                    <p class="text-xs text-stone-500">Administrator</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main content -->
    <div id="mainContent" class="main-content min-h-screen">

        <!-- Top navbar -->
        <header class="h-20 bg-white border-b border-stone-200 flex items-center justify-between px-4 sm:px-6 lg:px-8 sticky top-0 z-30">

            <div class="flex items-center gap-4">

                <!-- Mobile menu -->
                <button id="openMobileSidebar"
                        class="lg:hidden text-2xl text-stone-600">
                    ☰
                </button>

                <!-- Desktop collapse -->
                <button id="toggleDesktopSidebar"
                        class="hidden lg:block text-xl text-stone-500 hover:text-primary">
                    ☰
                </button>

                <div>
                    <h2 class="text-lg sm:text-xl font-bold text-ink">
                        @yield('page-title', 'Dashboard')
                    </h2>
                    <p class="text-xs text-stone-500 hidden sm:block">
                        CanDeliver administration
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3 sm:gap-5">

                <a href="{{ url('/') }}"
                   target="_blank"
                   class="hidden sm:inline text-sm text-stone-500 hover:text-primary">
                    View CanDeliver ↗
                </a>

                <div class="relative">
                    <span class="text-xl">♧</span>
                </div>

                <div class="">
                    <a href="{{ route('admin.notifications.index') }}"
   class="relative inline-flex items-center gap-2">

    <span>Notifications</span>

    @if($unreadNotifications->count() > 0)
        <span class="bg-red-500 text-white text-xs rounded-full px-2 py-1">
            {{ $unreadNotifications->count() }}
        </span>
    @endif

</a>
                </div>

                <div class="hidden sm:block text-right">
                    <p class="text-sm font-semibold">
                        {{ auth()->user()->name ?? 'Admin' }}
                    </p>
                    <p class="text-xs text-stone-500">Administrator</p>
                </div>

                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                            class="text-sm font-medium text-red-600 hover:text-red-700">
                        Logout
                    </button>
                </form>
            </div>
        </header>

        <!-- Page content -->
        <main class="p-4 sm:p-6 lg:p-8">
            @if(session('success'))
                <div class="mb-5 rounded-lg bg-soft text-primary px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 rounded-lg bg-red-50 text-red-700 px-4 py-3 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="px-6 py-5 text-center text-xs text-stone-400">
            &copy; {{ date('Y') }} CanDeliver. All rights reserved.
        </footer>
    </div>

    <script>
        const sidebar = document.getElementById('adminSidebar');
        const mainContent = document.getElementById('mainContent');
        const overlay = document.getElementById('sidebarOverlay');

        const openMobile = () => {
            sidebar.classList.add('mobile-open');
            overlay.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        };

        const closeMobile = () => {
            sidebar.classList.remove('mobile-open');
            overlay.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        };

        document.getElementById('openMobileSidebar')
            ?.addEventListener('click', openMobile);

        document.getElementById('closeMobileSidebar')
            ?.addEventListener('click', closeMobile);

        overlay.addEventListener('click', closeMobile);

        document.getElementById('toggleDesktopSidebar')
            ?.addEventListener('click', () => {
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('expanded');
            });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') closeMobile();
        });

        sidebar.querySelectorAll('nav a').forEach(link => {
            link.addEventListener('click', closeMobile);
        });
    </script>

    @stack('scripts')

</body>
</html>
