
<div class="max-w-7xl mx-auto px-4 lg:px-8">

            <div class="flex items-center justify-between gap-5 py-4">

                <!-- LOGO -->
                @include('partials.layouts.header.logo')


                <!-- SEARCH BAR -->
                @include('partials.layouts.header.search')


                <!-- ACCOUNT AREA -->
                 @include('partials.layouts.header.account')
            </div>


            <!-- MOBILE SEARCH -->
            <div class="md:hidden pb-4">
                <form action="{{ route('products.index') }}" method="GET"
                    class="flex items-center bg-gray-100 rounded-full px-4">

                    <i class="fa-solid fa-magnifying-glass text-gray-400"></i>

                    <input type="text" name="search" placeholder="Search products..."
                        class="w-full bg-transparent px-3 py-3 outline-none text-sm">

                    <button type="submit" class="text-emerald-700">
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>
            </div>

        </div>