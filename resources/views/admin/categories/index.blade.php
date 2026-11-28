
@extends('layouts.admin')

@section('title', 'Category Management')
@section('page-title', 'Category Management')

@section('content')

<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-ink">Categories</h2>
            <p class="text-sm text-stone-500 mt-1">
                Manage CanDeliver categories and subcategories.
            </p>
        </div>

        <a href="{{ route('admin.categories.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5
                  bg-primary text-white rounded-xl font-semibold
                  hover:bg-emerald-800 transition shadow-sm">
            <i class="fas fa-plus"></i>
            Add Category
        </a>

        
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- Statistics --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

        <div class="bg-white rounded-2xl border border-stone-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-stone-500">Total Categories</p>
                    <h3 class="text-3xl font-bold text-ink mt-2">
                        {{ number_format($stats['total']) }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-primary flex items-center justify-center">
                    <i class="fas fa-folder text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-stone-500">Active Categories</p>
                    <h3 class="text-3xl font-bold text-emerald-700 mt-2">
                        {{ number_format($stats['active']) }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-stone-500">Inactive Categories</p>
                    <h3 class="text-3xl font-bold text-amber-600 mt-2">
                        {{ number_format($stats['inactive']) }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i class="fas fa-eye-slash text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-stone-500">Parent Categories</p>
                    <h3 class="text-3xl font-bold text-ink mt-2">
                        {{ number_format($stats['parents']) }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-orange-50 text-accent flex items-center justify-center">
                    <i class="fas fa-folder-tree text-xl"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- Search and Filters --}}
    <div class="bg-white rounded-2xl border border-stone-200 p-5">

        <form action="{{ route('admin.categories.index') }}"
              method="GET"
              class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">

            <div class="xl:col-span-2">
                <label class="block text-sm font-medium text-stone-700 mb-2">
                    Search categories
                </label>

                <div class="relative">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-stone-400"></i>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search by category name..."
                        class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-stone-300
                               focus:ring-2 focus:ring-primary focus:border-primary outline-none"
                    >
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700 mb-2">
                    Status
                </label>

                <select name="status"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-300
                               focus:ring-2 focus:ring-primary outline-none">
                    <option value="">All statuses</option>
                    <option value="1" @selected(request('status') === '1')>Active</option>
                    <option value="0" @selected(request('status') === '0')>Inactive</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700 mb-2">
                    Category Type
                </label>

                <select name="type"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-300
                               focus:ring-2 focus:ring-primary outline-none">
                    <option value="">All categories</option>
                    <option value="parent" @selected(request('type') === 'parent')>
                        Parent categories
                    </option>
                    <option value="child" @selected(request('type') === 'child')>
                        Subcategories
                    </option>
                </select>
            </div>

            <div class="md:col-span-2 xl:col-span-4 flex flex-wrap gap-3">
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-primary text-white
                               font-semibold hover:bg-emerald-800 transition">
                    <i class="fas fa-filter mr-2"></i>
                    Apply Filters
                </button>

                <a href="{{ route('admin.categories.index') }}"
                   class="px-5 py-2.5 rounded-xl border border-stone-300
                          text-stone-600 hover:bg-stone-50 transition">
                    Clear Filters
                </a>
            </div>

        </form>
    </div>

    {{-- Categories Table --}}
    <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between
                    gap-2 p-5 border-b border-stone-200">
            <div>
                <h3 class="font-bold text-lg text-ink">All Categories</h3>
                <p class="text-sm text-stone-500">
                    Showing {{ $categories->firstItem() ?? 0 }}
                    to {{ $categories->lastItem() ?? 0 }}
                    of {{ $categories->total() }} categories
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[950px] text-left">

                <thead class="bg-stone-50 border-b border-stone-200">
                    <tr class="text-xs uppercase tracking-wider text-stone-500">
                        <th class="px-5 py-4 font-semibold">Category</th>
                        <th class="px-5 py-4 font-semibold">Parent</th>
                        <th class="px-5 py-4 font-semibold text-center">Subcategories</th>
                        <th class="px-5 py-4 font-semibold text-center">Listings</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 font-semibold">Sort Order</th>
                        <th class="px-5 py-4 font-semibold text-right">Actions</th>
                        <th class="px-5 py-4 font-semibold text-right">Attribute</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-stone-100">

                    @forelse($categories as $category)

                        <tr class="hover:bg-stone-50 transition">

                            {{-- Category Details --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">

                                    @if($category->image)
                                        <img
                                            src="{{ asset('storage/' . $category->image) }}"
                                            alt="{{ $category->name }}"
                                            class="w-12 h-12 rounded-xl object-cover border border-stone-200"
                                        >
                                    @else
                                        <div class="w-12 h-12 rounded-xl bg-emerald-50
                                                    text-primary flex items-center justify-center">
                                            <i class="fas fa-folder text-lg"></i>
                                        </div>
                                    @endif

                                    <div>
                                        <p class="font-semibold text-ink">
                                            {{ $category->name }}
                                        </p>
                                        <p class="text-xs text-stone-500 mt-1">
                                            {{ $category->slug }}
                                        </p>
                                    </div>

                                </div>
                            </td>

                            {{-- Parent Category --}}
                            <td class="px-5 py-4">
                                @if($category->parent)
                                    <span class="text-sm text-stone-700">
                                        <i class="fas fa-level-up-alt text-stone-400 mr-2"></i>
                                        {{ $category->parent->name }}
                                    </span>
                                @else
                                    <span class="text-xs font-medium text-primary
                                                 bg-emerald-50 px-3 py-1.5 rounded-full">
                                        Parent Category
                                    </span>
                                @endif
                            </td>

                            {{-- Children Count --}}
                            <td class="px-5 py-4 text-center">
                                <span class="text-sm font-semibold text-ink">
                                    {{ $category->children_count }}
                                </span>
                            </td>

                            {{-- Product Count --}}
                            <td class="px-5 py-4 text-center">
                                <span class="text-sm font-semibold text-ink">
                                    {{ $category->products_count }}
                                </span>
                            </td>

                            {{-- Status --}}
                            <td class="px-5 py-4">
                                @if($category->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5
                                                 rounded-full bg-emerald-50 text-emerald-700
                                                 text-xs font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5
                                                 rounded-full bg-stone-100 text-stone-600
                                                 text-xs font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-stone-400"></span>
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            {{-- Sort Order --}}
                            <td class="px-5 py-4 text-sm text-stone-600">
                                {{ $category->sort_order }}
                            </td>

                            {{-- Actions --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">

                                    <a href="{{ route('admin.categories.edit', $category) }}"
                                       title="Edit category"
                                       class="w-9 h-9 rounded-lg flex items-center justify-center
                                              text-blue-600 bg-blue-50 hover:bg-blue-100 transition">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('admin.categories.toggle-status', $category) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                title="{{ $category->is_active ? 'Deactivate' : 'Activate' }}"
                                                class="w-9 h-9 rounded-lg flex items-center justify-center
                                                       text-amber-600 bg-amber-50 hover:bg-amber-100 transition">
                                            <i class="fas {{ $category->is_active ? 'fa-toggle-on' : 'fa-toggle-off' }}"></i>
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.categories.destroy', $category) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this category?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                title="Delete category"
                                                class="w-9 h-9 rounded-lg flex items-center justify-center
                                                       text-red-600 bg-red-50 hover:bg-red-100 transition">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                            <td><a href="{{ route('admin.categories.attributes.index', $category) }}"
   title="Manage attributes"
   class="w-9 h-9 rounded-lg flex items-center justify-center
          text-primary bg-emerald-50 hover:bg-emerald-100 transition">
    <i class="fas fa-list-check"></i> Add Attributes    
</a></td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 rounded-full bg-stone-100
                                                flex items-center justify-center mb-4">
                                        <i class="fas fa-folder-open text-2xl text-stone-400"></i>
                                    </div>

                                    <h3 class="font-semibold text-ink">
                                        No categories found
                                    </h3>

                                    <p class="text-sm text-stone-500 mt-1">
                                        Try changing your filters or create a new category.
                                    </p>

                                    <a href="{{ route('admin.categories.create') }}"
                                       class="mt-4 text-primary font-semibold hover:underline">
                                        Add your first category
                                    </a>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if($categories->hasPages())
            <div class="p-5 border-t border-stone-200">
                {{ $categories->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
