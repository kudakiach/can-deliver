 <!-- SEARCH BAR -->
 <div class="hidden md:block flex-1 max-w-2xl">

     <form action="{{ route('products.index') }}" method="GET"
         class="flex items-center border border-gray-200
                             rounded-full overflow-hidden bg-gray-50
                             focus-within:border-emerald-600">

         <i class="fa-solid fa-magnifying-glass text-gray-400 ml-5"></i>

         <input type="text" name="search" value="{{ request('search') }}"
             placeholder="Search products, brands and categories..."
             class="w-full bg-transparent px-4 py-3 outline-none text-sm">

         <button type="submit"
             class="bg-emerald-700 hover:bg-emerald-800
                                   text-white px-7 py-3 text-sm font-semibold">
             Search
         </button>

     </form>
 </div>
