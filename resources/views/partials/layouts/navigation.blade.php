 <nav class="border-t border-gray-100">

     <div class="max-w-7xl mx-auto px-4 lg:px-8">

         <div id="desktopNavigation" class="hidden lg:flex items-center gap-9 h-14">

             <!-- 1. ALL CATEGORIES MEGA MENU -->
             <div class="relative category-trigger h-full flex items-center">

                 <button type="button"
                     class="flex items-center gap-3 
                                   text-black px-5 py-3 rounded-t-lg
                                   font-semibold text-sm hover:bg-emerald-600 hover:text-white">

                     <i class="fa-solid fa-bars"></i>


                 </button>


                 <!-- MEGA MENU -->
                 <div
                     class="mega-menu absolute left-0 top-full w-[850px]
                                bg-white shadow-2xl border border-gray-100
                                rounded-b-xl rounded-tr-xl z-50">

                     <div class="grid grid-cols-3 gap-6 p-6">

                         @foreach ($menuCategories ?? [] as $category)
                             <div class="space-y-3">

                                 <a href="{{ route('categories.show', $category->slug) }}"
                                     class="flex items-center gap-3 font-bold
                                              text-gray-800 hover:text-emerald-700">

                                     @if ($category->image)
                                         <img src="{{ asset('storage/' . $category->image) }}"
                                             class="w-9 h-9 rounded-lg object-cover">
                                     @else
                                         <i
                                             class="fa-solid fa-layer-group
                                                      text-emerald-700"></i>
                                     @endif

                                     {{ $category->name }}
                                 </a>

                                 @if ($category->children)
                                     <ul class="ml-12 space-y-2">
                                         @foreach ($category->children as $subcategory)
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
                         <a href="" class="text-sm font-semibold text-emerald-700">
                             Explore all categories
                             <i class="fa-solid fa-arrow-right ml-2"></i>
                         </a>
                     </div>

                 </div>
             </div>


             <!-- 2. HOME -->
             <a href="{{ route('home') }}" class="nav-link text-sm font-semibold text-emerald-700">
                 <i class="fa-solid fa-house mr-2"></i>
                 Home
             </a>


             <!-- 3. PRODUCTS -->
             <a href="{{ route('products.index') }}" class="nav-link text-sm font-medium text-gray-600">
                 <i class="fa-solid fa-bag-shopping mr-2"></i>
                 All Products
             </a>


             <!-- 4. SELLERS -->
             <a href="" class="nav-link text-sm font-medium text-gray-600">
                 <i class="fa-solid fa-store mr-2"></i>
                 Shops & Sellers
             </a>


             <!-- 5. PROMOTIONS -->
             <a href="" class="nav-link text-sm font-medium text-gray-600">
                 <i class="fa-solid fa-tags mr-2"></i>
                 Promotions
             </a>


             <!-- 6. HELP -->
             <a href="{{ route('support.index') }}"
                 class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-emerald-700 transition">
                 <i class="fa-solid fa-circle-question"></i>
                 <span>Help &amp; Support</span>
             </a>

         </div>




         <!-- MOBILE NAVIGATION -->
         <div id="mobileNavigation" class="hidden lg:hidden py-4 space-y-2">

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

                 @foreach ($menuCategories ?? [] as $category)
                     <div class="py-2">
                         <a href="" class="font-semibold text-sm text-gray-800">
                             {{ $category->name }}
                         </a>

                         @foreach ($category->children ?? [] as $subcategory)
                             <a href="" class="block py-2 pl-4 text-sm text-gray-500">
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
