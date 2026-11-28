
@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Page header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
                <a href="{{ route('admin.categories.index') }}"
                   class="hover:text-emerald-700">
                    Categories
                </a>

                <i class="fas fa-chevron-right text-xs"></i>

                <span>{{ $category->name }}</span>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-gray-800">Attributes</span>
            </div>

            <h1 class="text-2xl font-bold text-gray-900">
                Category Attributes
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Manage the custom fields used by sellers when listing products in
                <span class="font-semibold text-gray-700">{{ $category->name }}</span>.
            </p>
        </div>

        <a href="{{ route('admin.categories.attributes.create', $category) }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5
                  rounded-lg bg-emerald-700 text-white text-sm font-semibold
                  hover:bg-emerald-800 transition">
            <i class="fas fa-plus"></i>
            Add Attribute
        </a>
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="flex items-center gap-3 p-4 rounded-lg bg-emerald-50
                    border border-emerald-200 text-emerald-800">
            <i class="fas fa-check-circle"></i>
            <span class="text-sm">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-center gap-3 p-4 rounded-lg bg-red-50
                    border border-red-200 text-red-800">
            <i class="fas fa-exclamation-circle"></i>
            <span class="text-sm">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Statistics --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

        <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Attributes</p>
                    <h3 class="text-2xl font-bold text-gray-900 mt-2">
                        {{ $stats['total'] ?? 0 }}
                    </h3>
                </div>
                <div class="w-11 h-11 rounded-lg bg-blue-50 text-blue-600
                            flex items-center justify-center">
                    <i class="fas fa-list text-lg"></i>
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Active</p>
                    <h3 class="text-2xl font-bold text-emerald-700 mt-2">
                        {{ $stats['active'] ?? 0 }}
                    </h3>
                </div>
                <div class="w-11 h-11 rounded-lg bg-emerald-50 text-emerald-600
                            flex items-center justify-center">
                    <i class="fas fa-check-circle text-lg"></i>
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Required</p>
                    <h3 class="text-2xl font-bold text-gray-900 mt-2">
                        {{ $stats['required'] ?? 0 }}
                    </h3>
                </div>
                <div class="w-11 h-11 rounded-lg bg-amber-50 text-amber-600
                            flex items-center justify-center">
                    <i class="fas fa-asterisk text-lg"></i>
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Filterable</p>
                    <h3 class="text-2xl font-bold text-gray-900 mt-2">
                        {{ $stats['filterable'] ?? 0 }}
                    </h3>
                </div>
                <div class="w-11 h-11 rounded-lg bg-purple-50 text-purple-600
                            flex items-center justify-center">
                    <i class="fas fa-filter text-lg"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- Filters --}}
    <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
        <form action="{{ route('admin.categories.attributes.index', $category) }}"
              method="GET"
              class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <div class="md:col-span-2">
                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">
                    Search attributes
                </label>

                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-1/2
                              -translate-y-1/2 text-gray-400"></i>

                    <input type="text"
                           name="search"
                           id="search"
                           value="{{ request('search') }}"
                           placeholder="Search by name or slug..."
                           class="w-full pl-10 pr-4 py-2.5 rounded-lg border
                                  border-gray-300 text-sm focus:ring-2
                                  focus:ring-emerald-500 focus:border-emerald-500">
                </div>
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                    Status
                </label>

                <select name="status"
                        id="status"
                        class="w-full px-3 py-2.5 rounded-lg border border-gray-300
                               text-sm bg-white focus:ring-2 focus:ring-emerald-500">
                    <option value="">All statuses</option>
                    <option value="1" @selected(request('status') === '1')>
                        Active
                    </option>
                    <option value="0" @selected(request('status') === '0')>
                        Inactive
                    </option>
                </select>
            </div>

            <div>
                <label for="input_type" class="block text-sm font-medium text-gray-700 mb-2">
                    Input Type
                </label>

                <select name="input_type"
                        id="input_type"
                        class="w-full px-3 py-2.5 rounded-lg border border-gray-300
                               text-sm bg-white focus:ring-2 focus:ring-emerald-500">
                    <option value="">All types</option>

                    @foreach([
                        'text' => 'Text',
                        'textarea' => 'Textarea',
                        'number' => 'Number',
                        'select' => 'Dropdown',
                        'radio' => 'Radio',
                        'checkbox' => 'Checkbox',
                        'date' => 'Date',
                        'email' => 'Email',
                        'url' => 'URL'
                    ] as $value => $label)
                        <option value="{{ $value }}"
                            @selected(request('input_type') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-4 flex flex-wrap gap-2 justify-end">
                <a href="{{ route('admin.categories.attributes.index', $category) }}"
                   class="px-4 py-2.5 rounded-lg border border-gray-300
                          text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Reset
                </a>

                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-gray-900 text-white
                               text-sm font-semibold hover:bg-gray-800">
                    <i class="fas fa-filter mr-1"></i>
                    Apply Filters
                </button>
            </div>
        </form>
    </div>

    {{-- Attributes table --}}
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

        <div class="px-5 py-4 border-b border-gray-100 flex flex-col sm:flex-row
                    sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-semibold text-gray-900">
                    Attributes
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    Custom fields configured for this category.
                </p>
            </div>

            <span class="text-sm text-gray-500">
                {{ $attributes->total() }} records
            </span>
        </div>

        @if($attributes->count())

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">

                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Attribute</th>
                            <th class="px-5 py-3 font-semibold">Input Type</th>
                            <th class="px-5 py-3 font-semibold">Options</th>
                            <th class="px-5 py-3 font-semibold">Settings</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold">Order</th>
                            <th class="px-5 py-3 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach($attributes as $attribute)
                            <tr class="hover:bg-gray-50 transition">

                                {{-- Attribute name --}}
                                <td class="px-5 py-4">
                                    <div class="font-semibold text-gray-900">
                                        {{ $attribute->name }}
                                    </div>
                                    <div class="text-xs text-gray-500 mt-1">
                                        {{ $attribute->slug }}
                                    </div>
                                </td>

                                {{-- Input type --}}
                                <td class="px-5 py-4">
                                    @php
                                        $typeLabels = [
                                            'text' => 'Text',
                                            'textarea' => 'Textarea',
                                            'number' => 'Number',
                                            'select' => 'Dropdown',
                                            'radio' => 'Radio',
                                            'checkbox' => 'Checkbox',
                                            'date' => 'Date',
                                            'email' => 'Email',
                                            'url' => 'URL',
                                        ];
                                    @endphp

                                    <span class="inline-flex items-center px-2.5 py-1
                                                 rounded-md bg-gray-100 text-gray-700
                                                 text-xs font-medium">
                                        {{ $typeLabels[$attribute->input_type] ?? ucfirst($attribute->input_type) }}
                                    </span>
                                </td>

                                {{-- Options --}}
                                <td class="px-5 py-4">
                                    @if(in_array($attribute->input_type, ['select', 'radio', 'checkbox']))
                                        <div class="flex flex-wrap gap-1 max-w-xs">
                                            @forelse($attribute->options ?? [] as $option)
                                                <span class="px-2 py-1 rounded-md bg-emerald-50
                                                             text-emerald-700 text-xs">
                                                    {{ $option }}
                                                </span>
                                            @empty
                                                <span class="text-xs text-gray-400">
                                                    No options
                                                </span>
                                            @endforelse
                                        </div>
                                    @else
                                        <span class="text-xs text-gray-400">Not applicable</span>
                                    @endif
                                </td>

                                {{-- Settings --}}
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap gap-1.5">
                                        @if($attribute->is_required)
                                            <span class="px-2 py-1 rounded-md bg-red-50
                                                         text-red-700 text-xs">
                                                Required
                                            </span>
                                        @endif

                                        @if($attribute->is_filterable)
                                            <span class="px-2 py-1 rounded-md bg-purple-50
                                                         text-purple-700 text-xs">
                                                Filterable
                                            </span>
                                        @endif

                                        @if(!$attribute->is_required && !$attribute->is_filterable)
                                            <span class="text-xs text-gray-400">Standard</span>
                                        @endif
                                    </div>
                                </td>

                                {{-- Status --}}
                                <td class="px-5 py-4">
                                    @if($attribute->is_active)
                                        <span class="inline-flex items-center gap-1.5
                                                     text-emerald-700 text-xs font-semibold">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5
                                                     text-gray-500 text-xs font-semibold">
                                            <span class="w-2 h-2 rounded-full bg-gray-400"></span>
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                {{-- Sort order --}}
                                <td class="px-5 py-4 text-gray-600">
                                    {{ $attribute->sort_order }}
                                </td>

                                {{-- Actions --}}
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">

                                        <a href="{{ route('admin.categories.attributes.edit', [$category, $attribute]) }}"
                                           title="Edit attribute"
                                           class="w-9 h-9 rounded-lg flex items-center
                                                  justify-center text-blue-600 bg-blue-50
                                                  hover:bg-blue-100">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('admin.categories.attributes.toggle-status', [$category, $attribute]) }}"
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    title="{{ $attribute->is_active ? 'Deactivate' : 'Activate' }}"
                                                    class="w-9 h-9 rounded-lg flex items-center
                                                           justify-center text-amber-600 bg-amber-50
                                                           hover:bg-amber-100">
                                                <i class="fas fa-power-off"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.categories.attributes.destroy', [$category, $attribute]) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this attribute? This action cannot be undone.');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    title="Delete attribute"
                                                    class="w-9 h-9 rounded-lg flex items-center
                                                           justify-center text-red-600 bg-red-50
                                                           hover:bg-red-100">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="px-5 py-4 border-t border-gray-100">
                {{ $attributes->withQueryString()->links() }}
            </div>

        @else

            {{-- Empty state --}}
            <div class="py-16 px-6 text-center">
                <div class="w-16 h-16 rounded-full bg-emerald-50 text-emerald-600
                            flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-list text-2xl"></i>
                </div>

                <h3 class="text-lg font-semibold text-gray-900">
                    No attributes found
                </h3>

                <p class="text-sm text-gray-500 mt-2 max-w-md mx-auto">
                    This category does not have any attributes yet, or no attributes
                    match your filters. Add an attribute to define the information
                    sellers should provide when listing products.
                </p>

                <a href="{{ route('admin.categories.attributes.create', $category) }}"
                   class="inline-flex items-center gap-2 mt-5 px-5 py-2.5
                          rounded-lg bg-emerald-700 text-white text-sm
                          font-semibold hover:bg-emerald-800">
                    <i class="fas fa-plus"></i>
                    Create First Attribute
                </a>
            </div>

        @endif

    </div>

</div>
@endsection
