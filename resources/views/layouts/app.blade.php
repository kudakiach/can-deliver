<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'CanDeliver Marketplace')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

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
   

    @stack('styles')
</head>

<body class="min-h-screen flex flex-col">

    <!-- HEADER -->
    <header class="bg-white shadow-sm sticky top-0 z-50">

        <!-- TOP HEADER -->
        @include('partials.layouts.top-header')


        <!-- MAIN NAVIGATION: SIX SECTIONS -->
       @include('partials.layouts.navigation')

    </header>


    <!-- PAGE CONTENT -->
    <main class="flex-grow">

        @if (session('success'))
            <div class="max-w-7xl mx-auto px-4 mt-4">
                <div class="bg-green-50 border border-green-200 text-green-700
                        rounded-lg p-4">
                    <i class="fa-solid fa-circle-check mr-2"></i>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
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
    @include('partials.layouts.footer')

    <script>
        const mobileToggle = document.getElementById('mobileToggle');
        const mobileNavigation = document.getElementById('mobileNavigation');

        mobileToggle.addEventListener('click', () => {
            mobileNavigation.classList.toggle('hidden');

            mobileToggle.innerHTML = mobileNavigation.classList.contains('hidden') ?
                '<i class="fa-solid fa-bars"></i>' :
                '<i class="fa-solid fa-xmark"></i>';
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
