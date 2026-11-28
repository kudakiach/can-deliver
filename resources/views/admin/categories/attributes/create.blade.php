
@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    {{-- Page header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
                <a href="{{ route('admin.categories.index') }}"
                   class="hover:text-emerald-700">
                    Categories
                </a>
                <i class="fas fa-chevron-right text-xs"></i>
                <a href="{{ route('admin.categories.attributes.index', $category) }}"
                   class="hover:text-emerald-700">
                    {{ $category->name }} Attributes
                </a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-gray-800">Create</span>
            </div>

            <h1 class="text-2xl font-bold text-gray-900">
                Create Category Attribute
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Add a custom field to the {{ $category->name }} category.
            </p>
        </div>

        <a href="{{ route('admin.categories.attributes.index', $category) }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5
                  border border-gray-300 rounded-lg text-sm font-medium
                  text-gray-700 hover:bg-gray-50">
            <i class="fas fa-arrow-left"></i>
            Back to Attributes
        </a>
    </div>

    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl p-4">
            <div class="flex items-center gap-2 text-red-700 font-semibold mb-2">
                <i class="fas fa-exclamation-circle"></i>
                Please correct the following errors:
            </div>

            <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.categories.attributes.store', $category) }}"
          method="POST"
          id="attributeForm"
          class="space-y-6">

        @csrf

        {{-- Basic information --}}
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="font-semibold text-gray-900">
                    <i class="fas fa-info-circle text-emerald-600 mr-2"></i>
                    Attribute Information
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Define the name and type of the attribute.
                </p>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- Name --}}
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Attribute Name <span class="text-red-500">*</span>
                    </label>

                    <input type="text"
                           name="name"
                           id="name"
                           value="{{ old('name') }}"
                           required
                           maxlength="100"
                           placeholder="e.g. Brand, Size, Condition"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5
                                  text-sm focus:ring-2 focus:ring-emerald-500
                                  focus:border-emerald-500">

                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Slug --}}
                <div>
                    <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">
                        Slug
                    </label>

                    <input type="text"
                           name="slug"
                           id="slug"
                           value="{{ old('slug') }}"
                           maxlength="120"
                           placeholder="e.g. brand, shoe-size"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5
                                  text-sm focus:ring-2 focus:ring-emerald-500
                                  focus:border-emerald-500">

                    <p class="text-xs text-gray-500 mt-1">
                        Used internally to identify this attribute.
                    </p>

                    @error('slug')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Input type --}}
                <div>
                    <label for="input_type" class="block text-sm font-medium text-gray-700 mb-2">
                        Input Type <span class="text-red-500">*</span>
                    </label>

                    <select name="input_type"
                            id="input_type"
                            required
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5
                                   text-sm bg-white focus:ring-2 focus:ring-emerald-500
                                   focus:border-emerald-500">

                        <option value="">Select input type</option>

                        <option value="text" @selected(old('input_type') === 'text')>
                            Text
                        </option>
                        <option value="textarea" @selected(old('input_type') === 'textarea')>
                            Textarea
                        </option>
                        <option value="number" @selected(old('input_type') === 'number')>
                            Number
                        </option>
                        <option value="select" @selected(old('input_type') === 'select')>
                            Dropdown Select
                        </option>
                        <option value="radio" @selected(old('input_type') === 'radio')>
                            Radio Buttons
                        </option>
                        <option value="checkbox" @selected(old('input_type') === 'checkbox')>
                            Checkboxes
                        </option>
                        <option value="date" @selected(old('input_type') === 'date')>
                            Date
                        </option>
                        <option value="email" @selected(old('input_type') === 'email')>
                            Email
                        </option>
                        <option value="url" @selected(old('input_type') === 'url')>
                            URL
                        </option>
                    </select>

                    @error('input_type')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Sort order --}}
                <div>
                    <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">
                        Sort Order
                    </label>

                    <input type="number"
                           name="sort_order"
                           id="sort_order"
                           min="0"
                           value="{{ old('sort_order', 0) }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5
                                  text-sm focus:ring-2 focus:ring-emerald-500
                                  focus:border-emerald-500">

                    <p class="text-xs text-gray-500 mt-1">
                        Lower numbers appear first.
                    </p>
                </div>

                {{-- Description/help text note --}}
                <div class="md:col-span-2">
                    <div class="rounded-lg bg-emerald-50 border border-emerald-100 p-4">
                        <div class="flex gap-3">
                            <i class="fas fa-lightbulb text-emerald-600 mt-1"></i>
                            <div class="text-sm text-emerald-800">
                                <p class="font-semibold">Attribute design tip</p>
                                <p class="mt-1">
                                    Use dropdowns for predefined values such as brand,
                                    condition, and size. Use text fields for values that
                                    sellers need to enter themselves.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- Dynamic options --}}
        <div id="optionsSection"
             class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden hidden">

            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h2 class="font-semibold text-gray-900">
                        <i class="fas fa-list text-emerald-600 mr-2"></i>
                        Attribute Options
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Add the choices sellers can select.
                    </p>
                </div>

                <button type="button"
                        id="addOptionBtn"
                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg
                               bg-emerald-700 text-white text-sm font-medium
                               hover:bg-emerald-800">
                    <i class="fas fa-plus"></i>
                    Add Option
                </button>
            </div>

            <div class="p-6">
                <div id="optionsContainer" class="space-y-3"></div>

                <p id="emptyOptionsMessage"
                   class="text-sm text-gray-500 text-center py-6">
                    No options added yet. Click "Add Option" to begin.
                </p>

                @error('options')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                @enderror
                @error('options.*')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Validation rules --}}
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="font-semibold text-gray-900">
                    <i class="fas fa-shield-alt text-emerald-600 mr-2"></i>
                    Validation Settings
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Configure basic validation for seller input.
                </p>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label for="min_length" class="block text-sm font-medium text-gray-700 mb-2">
                        Minimum Length
                    </label>
                    <input type="number"
                           id="min_length"
                           min="0"
                           placeholder="e.g. 2"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label for="max_length" class="block text-sm font-medium text-gray-700 mb-2">
                        Maximum Length
                    </label>
                    <input type="number"
                           id="max_length"
                           min="1"
                           placeholder="e.g. 100"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm">
                </div>

                <div id="minValueWrapper" class="hidden">
                    <label for="min_value" class="block text-sm font-medium text-gray-700 mb-2">
                        Minimum Value
                    </label>
                    <input type="number"
                           id="min_value"
                           step="any"
                           placeholder="e.g. 0"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm">
                </div>

                <div id="maxValueWrapper" class="hidden">
                    <label for="max_value" class="block text-sm font-medium text-gray-700 mb-2">
                        Maximum Value
                    </label>
                    <input type="number"
                           id="max_value"
                           step="any"
                           placeholder="e.g. 100000"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm">
                </div>

                <div class="md:col-span-2">
                    <p class="text-xs text-gray-500">
                        Leave validation limits empty if they are not required.
                    </p>
                </div>

            </div>

            {{-- Hidden JSON field populated by JavaScript --}}
            <input type="hidden"
       name="validation_rules[min]"
       id="validation_min">

<input type="hidden"
       name="validation_rules[max]"
       id="validation_max">
        </div>

        {{-- Attribute settings --}}
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="font-semibold text-gray-900">
                    <i class="fas fa-sliders-h text-emerald-600 mr-2"></i>
                    Attribute Settings
                </h2>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-5">

                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="hidden" name="is_required" value="0">
                    <input type="checkbox"
                           name="is_required"
                           value="1"
                           @checked(old('is_required', false))
                           class="mt-1 rounded text-emerald-600 focus:ring-emerald-500">

                    <span>
                        <span class="block text-sm font-semibold text-gray-800">
                            Required
                        </span>
                        <span class="block text-xs text-gray-500 mt-1">
                            Sellers must provide this value.
                        </span>
                    </span>
                </label>

                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="hidden" name="is_filterable" value="0">
                    <input type="checkbox"
                           name="is_filterable"
                           value="1"
                           @checked(old('is_filterable', false))
                           class="mt-1 rounded text-emerald-600 focus:ring-emerald-500">

                    <span>
                        <span class="block text-sm font-semibold text-gray-800">
                            Filterable
                        </span>
                        <span class="block text-xs text-gray-500 mt-1">
                            Customers can filter listings using this attribute.
                        </span>
                    </span>
                </label>

                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox"
                           name="is_active"
                           value="1"
                           @checked(old('is_active', true))
                           class="mt-1 rounded text-emerald-600 focus:ring-emerald-500">

                    <span>
                        <span class="block text-sm font-semibold text-gray-800">
                            Active
                        </span>
                        <span class="block text-xs text-gray-500 mt-1">
                            Make this attribute available to sellers.
                        </span>
                    </span>
                </label>

            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
            <a href="{{ route('admin.categories.attributes.index', $category) }}"
               class="px-5 py-3 rounded-lg border border-gray-300 text-gray-700
                      text-sm font-semibold text-center hover:bg-gray-50">
                Cancel
            </a>

            <button type="submit"
                    class="px-6 py-3 rounded-lg bg-emerald-700 text-white
                           text-sm font-semibold hover:bg-emerald-800
                           inline-flex items-center justify-center gap-2">
                <i class="fas fa-save"></i>
                Save Attribute
            </button>
        </div>

    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputType = document.getElementById('input_type');
    const optionsSection = document.getElementById('optionsSection');
    const optionsContainer = document.getElementById('optionsContainer');
    const emptyOptionsMessage = document.getElementById('emptyOptionsMessage');
    const addOptionBtn = document.getElementById('addOptionBtn');

    const minLength = document.getElementById('min_length');
    const maxLength = document.getElementById('max_length');
    const minValue = document.getElementById('min_value');
    const maxValue = document.getElementById('max_value');

    const validationRules = document.getElementById('validation_rules');

    let optionIndex = 0;

    const optionTypes = ['select', 'radio', 'checkbox'];

    function updateInputType() {
        const type = inputType.value;

        optionsSection.classList.toggle(
            'hidden',
            !optionTypes.includes(type)
        );

        const numeric = type === 'number';

        document.getElementById('minValueWrapper')
            .classList.toggle('hidden', !numeric);

        document.getElementById('maxValueWrapper')
            .classList.toggle('hidden', !numeric);

        const textBased = ['text', 'textarea'].includes(type);

        minLength.closest('div').classList.toggle('hidden', !textBased);
        maxLength.closest('div').classList.toggle('hidden', !textBased);
    }

    function updateEmptyMessage() {
        const rows = optionsContainer.querySelectorAll('.option-row');

        emptyOptionsMessage.classList.toggle('hidden', rows.length > 0);
    }

    function addOption(value = '') {
        const row = document.createElement('div');
        row.className = 'option-row flex items-center gap-3';

        const label = document.createElement('label');
        label.className = 'text-xs text-gray-500 w-7';
        label.textContent = (optionsContainer.children.length + 1) + '.';

        const input = document.createElement('input');
        input.type = 'text';
        input.name = 'options[]';
        input.value = value;
        input.required = true;
        input.maxLength = 100;
        input.placeholder = 'Enter option value';
        input.className = 'flex-1 rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500';

        const removeButton = document.createElement('button');
        removeButton.type = 'button';
        removeButton.className = 'w-10 h-10 rounded-lg text-red-500 bg-red-50 hover:bg-red-100 flex items-center justify-center';
        removeButton.innerHTML = '<i class="fas fa-trash"></i>';
        removeButton.setAttribute('aria-label', 'Remove option');

        removeButton.addEventListener('click', function () {
            row.remove();
            updateOptionNumbers();
            updateEmptyMessage();
        });

        row.appendChild(label);
        row.appendChild(input);
        row.appendChild(removeButton);

        optionsContainer.appendChild(row);

        updateEmptyMessage();
        input.focus();
    }

    function updateOptionNumbers() {
        optionsContainer.querySelectorAll('.option-row').forEach((row, index) => {
            row.querySelector('label').textContent = (index + 1) + '.';
        });
    }

    addOptionBtn.addEventListener('click', function () {
        addOption();
    });

    inputType.addEventListener('change', updateInputType);

    function updateValidationRules() {
    const type = inputType.value;

    const min = type === 'number'
        ? minValue.value
        : minLength.value;

    const max = type === 'number'
        ? maxValue.value
        : maxLength.value;

    document.getElementById('validation_min').value = min;
    document.getElementById('validation_max').value = max;
}

    [minLength, maxLength, minValue, maxValue].forEach(input => {
        input.addEventListener('input', updateValidationRules);
    });

    inputType.addEventListener('change', updateValidationRules);

    document.getElementById('attributeForm').addEventListener('submit', function () {
        updateValidationRules();
    });

    // Generate slug automatically from attribute name.
    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');

    let slugManuallyEdited = slugInput.value.trim() !== '';

    slugInput.addEventListener('input', function () {
        slugManuallyEdited = true;
    });

    nameInput.addEventListener('input', function () {
        if (!slugManuallyEdited) {
            slugInput.value = nameInput.value
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-|-$/g, '');
        }
    });

    // Restore old input values after validation failure.
    const oldOptions = @json(old('options', []));

    if (Array.isArray(oldOptions)) {
        oldOptions.forEach(value => addOption(value));
    }

    updateInputType();
    updateEmptyMessage();
    updateValidationRules();
});
</script>
@endpush
