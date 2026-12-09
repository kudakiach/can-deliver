 <!-- ACCOUNT AREA -->
 <div class="flex items-center gap-5 shrink-0">

     @auth

         <!-- WISHLIST -->
         <a href="#"
             class="flex gap-3 items-center text-gray-600
                              hover:text-emerald-700">

             <i class="fa-regular fa-heart text-2xl"></i>
             <span class="text-sm mt-1 hidden sm:block font-medium">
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

                 <div
                     class="bg-white rounded-xl shadow-xl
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

                     <a href="{{ route('referrals.index') }}"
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

                     <a href="{{ route('support.tickets') }}"
                         class="flex items-center gap-3 px-4 py-3
                                          text-sm hover:bg-emerald-50">
                         <i class="fa-solid fa-ticket text-emerald-700"></i>
                         Support Tickets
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
     <button id="mobileToggle" class="lg:hidden text-xl text-gray-700" aria-label="Open navigation">
         <i class="fa-solid fa-bars"></i>
     </button>

 </div>
