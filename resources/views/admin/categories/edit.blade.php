
@extends('layouts.admin')

@section('title', 'Edit Category')
@section('page-title', 'Edit Category')

@section('content')

<div class="max-w-4xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-2xl font-bold text-ink">Edit Category</h2>
            <p class="text-sm text-stone-500 mt-1">
                Update {{ $category->name }} and its display settings.
            </p>
        </div>

        <a href="{{ route('admin.categories.index') }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-stone-600 hover:text-primary">
            <i class="fas fa-arrow-left"></i>
            Back to Categories
        </a>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
            <p class="font-semibold mb-2">Please correct the following errors:</p>
            <ul class="list-disc pl-5 space-y-1 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.categories.update', $category) }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6">

        @csrf
        @method('PUT')

        {{-- Basic Information --}}
        <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden">

            <div class="p-5 border-b border-stone-200">
                <h3 class="font-bold text-ink">Basic Information</h3>
                <p class="text-sm text-stone-500 mt-1">
                    Update the category name and description.
                </p>
            </div>

            <div class="p-5 space-y-5">

                <div>
                    <label for="name" class="block text-sm font-semibold text-stone-700 mb-2">
                        Category Name <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $category->name) }}"
                        required
                        maxlength="100"
                        class="w-full px-4 py-3 rounded-xl border border-stone-300
                               focus:ring-2 focus:ring-primary focus:border-primary outline-none"
                    >

                    @error('name')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="slug" class="block text-sm font-semibold text-stone-700 mb-2">
                        URL Slug
                    </label>

                    <input
                        type="text"
                        name="slug"
                        id="slug"
                        value="{{ old('slug', $category->slug) }}"
                        maxlength="120"
                        class="w-full px-4 py-3 rounded-xl border border-stone-300
                               focus:ring-2 focus:ring-primary focus:border-primary outline-none"
                    >

                    <p class="text-xs text-stone-500 mt-1">
                        Used in category URLs. Leave blank to generate it from the name.
                    </p>

                    @error('slug')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-stone-700 mb-2">
                        Description
                    </label>

                    <textarea
                        name="description"
                        id="description"
                        rows="4"
                        placeholder="Describe what products belong in this category..."
                        class="w-full px-4 py-3 rounded-xl border border-stone-300
                               focus:ring-2 focus:ring-primary focus:border-primary outline-none"
                    >{{ old('description', $category->description) }}</textarea>

                    @error('description')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Category Structure --}}
        <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden">

            <div class="p-5 border-b border-stone-200">
                <h3 class="font-bold text-ink">Category Structure</h3>
                <p class="text-sm text-stone-500 mt-1">
                    Change the parent category if necessary.
                </p>
            </div>

            <div class="p-5 space-y-4">

                <div>
                    <label for="parent_id" class="block text-sm font-semibold text-stone-700 mb-2">
                        Parent Category
                    </label>

                    <select
                        name="parent_id"
                        id="parent_id"
                        class="w-full px-4 py-3 rounded-xl border border-stone-300
                               focus:ring-2 focus:ring-primary focus:border-primary outline-none"
                    >
                        <option value="">None — Parent Category</option>

                        @foreach($parents as $parent)
                            <option value="{{ $parent->id }}"
                                @selected(old('parent_id', $category->parent_id) == $parent->id)>
                                {{ $parent->name }}
                            </option>
                        @endforeach
                    </select>

                    <p class="text-xs text-stone-500 mt-1">
                        Leave empty if this should be a parent category.
                    </p>

                    @error('parent_id')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                @if($category->children()->exists())
                    <div class="rounded-xl bg-amber-50 border border-amber-200 p-4 text-sm text-amber-800">
                        <i class="fas fa-info-circle mr-2"></i>
                        This category has subcategories. Changing its parent may affect your category hierarchy.
                    </div>
                @endif

            </div>
        </div>

        {{-- Image and Display Settings --}}
        <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden">

            <div class="p-5 border-b border-stone-200">
                <h3 class="font-bold text-ink">Display Settings</h3>
                <p class="text-sm text-stone-500 mt-1">
                    Update the image, ordering and visibility.
                </p>
            </div>

            <div class="p-5 space-y-5">

                <div>
                    <label for="image" class="block text-sm font-semibold text-stone-700 mb-2">
                        Category Image
                    </label>

                    <div class="flex flex-col sm:flex-row gap-4 sm:items-center">

                        <div id="image-preview"
                             class="w-28 h-28 rounded-xl border border-stone-200
                                    bg-stone-50 flex items-center justify-center overflow-hidden">

                            @if($category->image)
                                <img
                                    src="{{ asset('storage/' . $category->image) }}"
                                    alt="{{ $category->name }}"
                                    class="w-full h-full object-cover"
                                >
                            @else
                                <i class="fas fa-image text-3xl text-stone-300"></i>
                            @endif

                        </div>

                        <div class="flex-1">
                            <input
                                type="file"
                                name="image"
                                id="image"
                                accept="image/*"
                                class="block w-full text-sm text-stone-600
                                       file:mr-4 file:py-2 file:px-4 file:rounded-lg
                                       file:border-0 file:bg-emerald-50 file:text-primary
                                       file:font-semibold hover:file:bg-emerald-100"
                            >

                            <p class="text-xs text-stone-500 mt-2">
                                Select a new image to replace the current one.
                                JPG, PNG or WebP. Maximum 2 MB.
                            </p>

                            @error('image')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                <div>
                    <label for="sort_order" class="block text-sm font-semibold text-stone-700 mb-2">
                        Sort Order
                    </label>

                    <input
                        type="number"
                        name="sort_order"
                        id="sort_order"
                        min="0"
                        value="{{ old('sort_order', $category->sort_order) }}"
                        class="w-full px-4 py-3 rounded-xl border border-stone-300
                               focus:ring-2 focus:ring-primary focus:border-primary outline-none"
                    >

                    <p class="text-xs text-stone-500 mt-1">
                        Lower numbers appear first.
                    </p>

                    @error('sort_order')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-start gap-3 p-4 rounded-xl bg-stone-50">

                    <input
                        type="hidden"
                        name="is_active"
                        value="0"
                    >

                    <input
                        type="checkbox"
                        name="is_active"
                        id="is_active"
                        value="1"
                        @checked(old('is_active', $category->is_active) == '1')
                        class="mt-1 w-4 h-4 rounded border-stone-300 text-primary
                               focus:ring-primary"
                    >

                    <div>
                        <label for="is_active" class="font-semibold text-stone-800 text-sm">
                            Active Category
                        </label>
                        <p class="text-xs text-stone-500 mt-1">
                            Active categories can be displayed to customers and selected by sellers.
                        </p>
                    </div>

                </div>

            </div>
        </div>

        {{-- Form Actions --}}
        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

            <a href="{{ route('admin.categories.index') }}"
               class="px-6 py-3 text-center rounded-xl border border-stone-300
                      text-stone-600 font-semibold hover:bg-stone-50 transition">
                Cancel
            </a>

            <button type="submit"
                    class="px-6 py-3 rounded-xl bg-primary text-white
                           font-semibold hover:bg-emerald-800 transition">
                <i class="fas fa-save mr-2"></i>
                Save Changes
            </button>

        </div>

    </form>
</div>

@endsection

@push('scripts')
<script>
    document.getElementById('image')?.addEventListener('change', function (event) {
        const file = event.target.files[0];
        const preview = document.getElementById('image-preview');

        if (!file || !preview) return;

        if (!file.type.startsWith('image/')) {
            this.value = '';
            alert('Please select a valid image.');
            return;
        }

        const reader = new FileReader();

        reader.onload = function (e) {
            preview.innerHTML = `
                <img src="${e.target.result}"
                     class="w-full h-full object-cover"
                     alt="Category preview">
            `;
        };

        reader.readAsDataURL(file);
    });
</script>
@endpush
