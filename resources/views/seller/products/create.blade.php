@extends('layouts.seller')

@section('title', 'Create Product')

@section('content')
    <div class="min-h-screen bg-[#FAFAF7] px-4 py-6 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="mx-auto max-w-5xl">
            <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="mb-2 flex items-center gap-2 text-sm text-gray-500">
                        <a href="{{ route('seller.products.index') }}" class="hover:text-emerald-700">
                            My Products
                        </a>
                        <span>/</span>
                        <span class="text-gray-800">Create Product</span>
                    </div>

                    <h1 class="text-2xl font-bold tracking-tight text-[#1C1917]">
                        Create a new listing
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        Add your product details and reach potential buyers.
                    </p>
                </div>

                <a href="{{ route('seller.products.index') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-gray-200
                      bg-white px-4 py-2.5 text-sm font-semibold text-gray-700
                      shadow-sm transition hover:bg-gray-50">
                    <i class="fa-solid fa-arrow-left mr-2"></i>
                    Back to products
                </a>
            </div>

            {{-- Validation errors --}}
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-circle-exclamation mt-0.5 text-red-600"></i>
                        <div>
                            <h3 class="font-semibold text-red-800">
                                Please correct the following errors
                            </h3>
                            <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-700">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form id="productForm" action="{{ route('seller.products.store') }}" method="POST"
                enctype="multipart/form-data" id="productForm" class="space-y-6">

                @csrf

                {{-- SECTION 1: Product information --}}
                <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                    <div class="border-b border-gray-100 px-5 py-5 sm:px-7">
                        <div class="flex items-center gap-3">
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                                <i class="fa-solid fa-box"></i>
                            </div>
                            <div>
                                <h2 class="font-bold text-[#1C1917]">
                                    Product information
                                </h2>
                                <p class="text-xs text-gray-500">
                                    Tell buyers what you are selling.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-5 px-5 py-6 sm:grid-cols-2 sm:px-7">

                        <div class="sm:col-span-2">
                            <label for="title" class="mb-2 block text-sm font-semibold text-gray-700">
                                Product title <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}" maxlength="255"
                                required placeholder="e.g. Samsung Galaxy S23 Ultra 256GB"
                                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm
                                      outline-none transition placeholder:text-gray-400
                                      focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                        </div>

                        <!-- Quill editor styles -->



                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-800 mb-2">
                                Product Description
                                <span class="text-red-500">*</span>
                            </label>

                            <div
                                class="rounded-xl border border-gray-200 bg-white shadow-sm
                        overflow-hidden transition-all duration-200
                        focus-within:border-emerald-500
                        focus-within:ring-4 focus-within:ring-emerald-100">

                                <div id="descriptionEditor" class="bg-white text-gray-800" style="min-height: 250px;">
                                </div>

                            </div>

                            <input type="hidden" name="description" id="descriptionInput">

                            <div class="flex items-center justify-between mt-2">
                                <p class="text-xs text-gray-500">
                                    Format your description to attract more buyers.
                                </p>

                                <span class="text-xs text-emerald-600 font-medium">
                                    <i class="fas fa-pen-to-square mr-1"></i>
                                    Rich text editor
                                </span>
                            </div>

                            @error('description')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>


                        <div>
                            <label for="price" class="mb-2 block text-sm font-semibold text-gray-700">
                                Price
                            </label>
                            <div class="flex">
                                <select name="currency" id="currency"
                                    class="rounded-l-xl border border-r-0 border-gray-200 bg-gray-50 px-3 py-3 text-sm
                                           outline-none focus:border-emerald-600">
                                    <option value="KES" @selected(old('currency', 'KES') === 'KES')>KES</option>
                                    <option value="USD" @selected(old('currency') === 'USD')>USD</option>
                                </select>

                                <input type="number" name="price" id="price" value="{{ old('price') }}"
                                    min="0" step="0.01" placeholder="0.00"
                                    class="min-w-0 flex-1 rounded-r-xl border border-gray-200 px-4 py-3 text-sm
                                          outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                            </div>
                        </div>

                        <div>
                            <label for="price_type" class="mb-2 block text-sm font-semibold text-gray-700">
                                Price type <span class="text-red-500">*</span>
                            </label>
                            <select name="price_type" id="price_type" required
                                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm
                                       outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                                <option value="">Select price type</option>
                                <option value="fixed" @selected(old('price_type') === 'fixed')>Fixed price</option>
                                <option value="negotiable" @selected(old('price_type') === 'negotiable')>Negotiable</option>
                                <option value="contact" @selected(old('price_type') === 'contact')>Contact for price</option>
                            </select>
                        </div>

                        <div>
                            <label for="condition" class="mb-2 block text-sm font-semibold text-gray-700">
                                Product condition <span class="text-red-500">*</span>
                            </label>
                            <select name="condition" id="condition" required
                                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm
                                       outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                                <option value="">Select condition</option>
                                <option value="new" @selected(old('condition') === 'new')>Brand new</option>
                                <option value="like_new" @selected(old('condition') === 'like_new')>Like new</option>
                                <option value="used" @selected(old('condition') === 'used')>Used</option>
                                <option value="refurbished" @selected(old('condition') === 'refurbished')>Refurbished</option>
                            </select>
                        </div>

                    </div>
                </section>

                {{-- SECTION 2: Category and attributes --}}
                <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                    <div class="border-b border-gray-100 px-5 py-5 sm:px-7">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                                <i class="fa-solid fa-layer-group"></i>
                            </div>
                            <div>
                                <h2 class="font-bold text-[#1C1917]">
                                    Category and specifications
                                </h2>
                                <p class="text-xs text-gray-500">
                                    Choose a category and provide its product details.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-5 px-5 py-6 sm:px-7">

                        <div>
                            <label for="category_id" class="mb-2 block text-sm font-semibold text-gray-700">
                                Product category <span class="text-red-500">*</span>
                            </label>

                            <select name="category_id" id="category_id" required
                                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm
                                       outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                                <option value="">Choose a category</option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>

                            <p class="mt-1.5 text-xs text-gray-400">
                                Select the category that best describes your product.
                            </p>
                        </div>

                        <div id="attributesContainer" class="hidden border-t border-gray-100 pt-5">
                            <div class="mb-4">
                                <h3 class="font-semibold text-gray-800">
                                    Product specifications
                                </h3>
                                <p class="mt-1 text-xs text-gray-500">
                                    These fields are based on the category you selected.
                                </p>
                            </div>

                            <div id="attributesFields" class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            </div>
                        </div>

                        <div id="attributesLoading"
                            class="hidden rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                            <i class="fa-solid fa-spinner fa-spin mr-2"></i>
                            Loading category specifications...
                        </div>

                        <div id="attributesEmpty"
                            class="hidden rounded-xl border border-dashed border-gray-200 px-4 py-6 text-center text-sm text-gray-500">
                            No additional specifications are configured for this category.
                        </div>

                        <div id="attributesError" class="hidden rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">
                            Unable to load category specifications. Please try selecting the category again.
                        </div>

                    </div>
                </section>

                {{-- SECTION 3: Location and contact --}}
                <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">



                    <div class="grid grid-cols-1 gap-5 px-5 py-6 sm:grid-cols-2 sm:px-7">


                        <div class="md:col-span-2">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                                <i class="fas fa-map-marker-alt text-emerald-600 mr-2"></i>
                                Product Location
                            </h3>
                        </div>



                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                County <span class="text-red-500">*</span>
                            </label>

                            <select name="county_id" id="county_id" required
                                class="w-full rounded-lg border border-gray-300 p-3">
                                <option value="">Select County</option>
                            </select>
                            @error('county_id')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Sub-county <span class="text-red-500">*</span>
                            </label>

                            <select name="sub_county_id" id="sub_county_id" required disabled
                                class="w-full rounded-lg border border-gray-300 p-3">
                                <option value="">Select Sub-county</option>
                            </select>
                            @error('sub_county_id')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Ward <span class="text-red-500">*</span>
                            </label>

                            <select name="ward_id" id="ward_id" required disabled
                                class="w-full rounded-lg border border-gray-300 p-3">
                                <option value="">Select Ward</option>
                            </select>
                            @error('ward_id')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Area <span class="text-gray-400">(Optional)</span>
                            </label>

                            <select name="area_id" id="area_id" disabled
                                class="w-full rounded-lg border border-gray-300 p-3">
                                <option value="">Select Area (Optional)</option>
                            </select>
                            @error('area_id')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>




                    </div>
                </section>

                <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                    <div class="grid p-5">
                        <div class="md:col-span-2">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                                <i class="fas fa-map-marker-alt text-emerald-600 mr-2"></i>
                                Preffered Contact
                            </h3>
                        </div>

                        <div class="flex flex-wrap gap-3 md:col-span-2">
                            <label
                                class="flex cursor-pointer items-center gap-2 rounded-xl border border-gray-200 px-4 py-3 md:text-xl sm:text-sm text-gray-700 hover:border-emerald-500">
                                <input type="checkbox" name="contact_preferences[]" value="phone"
                                    @checked(in_array('phone', old('contact_preferences', [])))
                                    class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                                <i class="fa-solid fa-phone text-emerald-700 w-full"></i>
                                Phone
                            </label>

                            <label
                                class="flex cursor-pointer items-center gap-2 rounded-xl border border-gray-200 px-4 py-3 md:text-xl sm:text-sm text-gray-700 hover:border-emerald-500">
                                <input type="checkbox" name="contact_preferences[]" value="whatsapp"
                                    @checked(in_array('whatsapp', old('contact_preferences', [])))
                                    class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                                <i class="fa-brands fa-whatsapp text-green-600"></i>
                                WhatsApp
                            </label>
                        </div>
                    </div>
                </section>

                {{-- SECTION 4: Product images --}}
                <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                    <div class="border-b border-gray-100 px-5 py-5 sm:px-7">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                                <i class="fa-solid fa-images"></i>
                            </div>
                            <div>
                                <h2 class="font-bold text-[#1C1917]">
                                    Product photos
                                </h2>
                                <p class="text-xs text-gray-500">
                                    Upload clear images of the product.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="px-5 py-6 sm:px-7">

                        <label for="images" id="uploadArea"
                            class="flex cursor-pointer flex-col items-center justify-center rounded-2xl
                                  border-2 border-dashed border-gray-300 bg-gray-50 px-5 py-10
                                  text-center transition hover:border-emerald-500 hover:bg-emerald-50/50">

                            <div
                                class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700">
                                <i class="fa-solid fa-cloud-arrow-up text-2xl"></i>
                            </div>

                            <h3 class="font-semibold text-gray-800">
                                Click to upload product photos
                            </h3>

                            <p class="mt-1 text-sm text-gray-500">
                                Or drag and drop your images here
                            </p>

                            <p class="mt-3 text-xs text-gray-400">
                                JPG, PNG or WEBP · Maximum 5 images · 5MB each
                            </p>
                        </label>

                        <input type="file" name="images[]" id="images" accept="image/jpeg,image/png,image/webp"
                            multiple required class="hidden">

                        <div id="imagePreview" class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-5">
                        </div>

                        <p id="imageCount" class="mt-3 text-xs text-gray-500">
                            No images selected.
                        </p>
                    </div>
                </section>

                {{-- Submission notice and buttons --}}
                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4">
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-circle-info mt-0.5 text-amber-600"></i>
                        <div>
                            <p class="text-sm font-semibold text-amber-900">
                                Listing review
                            </p>
                            <p class="mt-1 text-sm text-amber-800">
                                Your product will be submitted for review before it is published on the marketplace.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route('seller.products.index') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-gray-200
                          bg-white px-6 py-3 text-sm font-semibold text-gray-700
                          transition hover:bg-gray-50">
                        Cancel
                    </a>

                    <button type="submit" id="submitButton"
                        class="inline-flex items-center justify-center rounded-xl bg-[#047857]
                               px-7 py-3 text-sm font-semibold text-white shadow-sm
                               transition hover:bg-emerald-800 disabled:cursor-not-allowed disabled:opacity-60">
                        <i class="fa-solid fa-paper-plane mr-2"></i>
                        Submit listing for review
                    </button>
                </div>

            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>

    <script>
        // Initialize the rich text editor
        const quill = new Quill('#descriptionEditor', {
            theme: 'snow',

            placeholder: 'Write a detailed product description...',

            modules: {
                toolbar: [
                    [{
                        header: [1, 2, 3, false]
                    }],
                    [{
                        size: ['small', false, 'large', 'huge']
                    }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{
                        list: 'ordered'
                    }, {
                        list: 'bullet'
                    }],
                    [{
                        align: []
                    }],
                    ['link'],
                    ['clean']
                ]
            }
        });

        // Restore previously submitted content
        const initialDescription = @json(old('description', $product->description ?? ''));

        if (initialDescription) {
            quill.clipboard.dangerouslyPasteHTML(initialDescription);
        }

        // Transfer formatted HTML into the hidden input
        document.querySelector('form').addEventListener('submit', function() {
            document.getElementById('descriptionInput').value =
                quill.getSemanticHTML();
        });

        const form = document.querySelector('#productForm');

        form.addEventListener('submit', function() {
            document.getElementById('descriptionInput').value =
                quill.getSemanticHTML();
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const categorySelect = document.getElementById('category_id');
            const attributesContainer = document.getElementById('attributesContainer');
            const attributesFields = document.getElementById('attributesFields');
            const attributesLoading = document.getElementById('attributesLoading');
            const attributesEmpty = document.getElementById('attributesEmpty');
            const attributesError = document.getElementById('attributesError');

            const imageInput = document.getElementById('images');
            const imagePreview = document.getElementById('imagePreview');
            const imageCount = document.getElementById('imageCount');
            const uploadArea = document.getElementById('uploadArea');
            const form = document.getElementById('productForm');
            const submitButton = document.getElementById('submitButton');

            const oldAttributes = @json(old('attributes', []));

            const attributesUrlTemplate = @json(route('seller.categories.attributes', ['category' => '__CATEGORY__']));

            function clearAttributeMessages() {
                attributesContainer.classList.add('hidden');
                attributesLoading.classList.add('hidden');
                attributesEmpty.classList.add('hidden');
                attributesError.classList.add('hidden');
            }

            function createLabel(attribute) {
                const label = document.createElement('label');

                label.className = 'mb-2 block text-sm font-semibold text-gray-700';
                label.textContent = attribute.name;

                if (attribute.is_required) {
                    const required = document.createElement('span');
                    required.className = 'text-red-500';
                    required.textContent = ' *';
                    label.appendChild(required);
                }

                return label;
            }

            function createInput(attribute, oldValue) {
                const name = `attributes[${attribute.id}]`;
                const type = attribute.input_type;

                const wrapper = document.createElement('div');

                if (type === 'textarea') {
                    const input = document.createElement('textarea');
                    input.name = name;
                    input.rows = 3;
                    input.value = oldValue ?? '';
                    input.placeholder = `Enter ${attribute.name.toLowerCase()}`;
                    input.className = inputClasses();

                    if (attribute.is_required) input.required = true;

                    wrapper.appendChild(input);
                    return wrapper;
                }

                if (type === 'select') {
                    const select = document.createElement('select');
                    select.name = name;
                    select.className = inputClasses();

                    const placeholder = new Option(
                        `Select ${attribute.name}`,
                        ''
                    );

                    select.appendChild(placeholder);

                    (attribute.options || []).forEach(option => {
                        const optionElement = new Option(option, option);
                        select.appendChild(optionElement);
                    });

                    select.value = oldValue ?? '';

                    if (attribute.is_required) select.required = true;

                    wrapper.appendChild(select);
                    return wrapper;
                }

                if (type === 'radio' || type === 'checkbox') {
                    const optionsContainer = document.createElement('div');
                    optionsContainer.className = 'space-y-2 rounded-xl border border-gray-200 p-3';

                    const oldValues = type === 'checkbox' ?
                        (Array.isArray(oldValue) ? oldValue : []) :
                        [oldValue];

                    (attribute.options || []).forEach((option, index) => {
                        const label = document.createElement('label');
                        label.className = 'flex cursor-pointer items-center gap-2 text-sm text-gray-700';

                        const input = document.createElement('input');
                        input.type = type;
                        input.name = type === 'checkbox' ? `${name}[]` : name;
                        input.value = option;
                        input.className = 'border-gray-300 text-emerald-600 focus:ring-emerald-500';

                        input.checked = oldValues.includes(option);

                        // Required checkbox groups need at least one checked option.
                        if (attribute.is_required && index === 0) {
                            input.required = true;
                        }

                        if (type === 'radio' && attribute.is_required) {
                            input.required = true;
                        }

                        const text = document.createElement('span');
                        text.textContent = option;

                        label.append(input, text);
                        optionsContainer.appendChild(label);
                    });

                    wrapper.appendChild(optionsContainer);
                    return wrapper;
                }

                const input = document.createElement('input');

                const supportedTypes = [
                    'text', 'number', 'date', 'email', 'url'
                ];

                input.type = supportedTypes.includes(type) ? type : 'text';
                input.name = name;
                input.value = oldValue ?? '';
                input.placeholder = `Enter ${attribute.name.toLowerCase()}`;
                input.className = inputClasses();

                if (attribute.is_required) input.required = true;

                const rules = attribute.validation_rules || {};

                if (type === 'number') {
                    if (rules.min !== undefined) input.min = rules.min;
                    if (rules.max !== undefined) input.max = rules.max;
                    input.step = 'any';
                } else {
                    if (rules.min !== undefined) input.minLength = rules.min;
                    if (rules.max !== undefined) input.maxLength = rules.max;
                }

                wrapper.appendChild(input);
                return wrapper;
            }

            function inputClasses() {
                return 'w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100';
            }

            function renderAttributes(attributes) {
                attributesFields.replaceChildren();

                if (!attributes.length) {
                    attributesEmpty.classList.remove('hidden');
                    return;
                }

                attributesContainer.classList.remove('hidden');

                attributes.forEach(attribute => {
                    const wrapper = document.createElement('div');

                    const label = createLabel(attribute);
                    const input = createInput(
                        attribute,
                        oldAttributes[attribute.id]
                    );

                    wrapper.append(label, input);

                    if (attribute.input_type === 'textarea' ||
                        attribute.input_type === 'checkbox' ||
                        attribute.input_type === 'radio') {
                        wrapper.classList.add('sm:col-span-2');
                    }

                    attributesFields.appendChild(wrapper);
                });
            }

            async function loadAttributes(categoryId) {
                clearAttributeMessages();
                attributesFields.replaceChildren();

                if (!categoryId) return;

                attributesLoading.classList.remove('hidden');

                try {
                    const url = attributesUrlTemplate.replace(
                        '__CATEGORY__',
                        encodeURIComponent(categoryId)
                    );

                    const response = await fetch(url, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (!response.ok) {
                        throw new Error('Unable to load attributes');
                    }

                    const attributes = await response.json();

                    attributesLoading.classList.add('hidden');
                    renderAttributes(attributes);

                } catch (error) {
                    console.error(error);
                    attributesLoading.classList.add('hidden');
                    attributesError.classList.remove('hidden');
                }
            }

            categorySelect.addEventListener('change', function() {
                loadAttributes(this.value);
            });

            // Restore category attributes after validation errors.
            if (categorySelect.value) {
                loadAttributes(categorySelect.value);
            }

            // Product image previews.
            function renderImages(files) {
                imagePreview.replaceChildren();

                const selectedFiles = Array.from(files);

                if (selectedFiles.length > 5) {
                    imageCount.textContent = 'You can upload a maximum of 5 images.';
                    imageCount.className = 'mt-3 text-xs text-red-600';
                    imageInput.value = '';
                    return;
                }

                if (!selectedFiles.length) {
                    imageCount.textContent = 'No images selected.';
                    imageCount.className = 'mt-3 text-xs text-gray-500';
                    return;
                }

                const validFiles = selectedFiles.every(file => {
                    return file.type.startsWith('image/') &&
                        file.size <= 5 * 1024 * 1024;
                });

                if (!validFiles) {
                    imageCount.textContent = 'Check that every image is valid and no larger than 5MB.';
                    imageCount.className = 'mt-3 text-xs text-red-600';
                    imageInput.value = '';
                    return;
                }

                imageCount.textContent =
                    `${selectedFiles.length} image(s) selected. The first image will be the primary image.`;
                imageCount.className = 'mt-3 text-xs text-emerald-700';

                selectedFiles.forEach((file, index) => {
                    const reader = new FileReader();

                    reader.onload = event => {
                        const wrapper = document.createElement('div');
                        wrapper.className =
                            'relative overflow-hidden rounded-xl border border-gray-200 bg-gray-50';

                        const image = document.createElement('img');
                        image.src = event.target.result;
                        image.alt = `Product image ${index + 1}`;
                        image.className = 'h-32 w-full object-cover';

                        wrapper.appendChild(image);

                        if (index === 0) {
                            const badge = document.createElement('span');
                            badge.textContent = 'Primary';
                            badge.className =
                                'absolute left-2 top-2 rounded-md bg-emerald-700 px-2 py-1 text-xs font-semibold text-white';
                            wrapper.appendChild(badge);
                        }

                        imagePreview.appendChild(wrapper);
                    };

                    reader.readAsDataURL(file);
                });
            }

            imageInput.addEventListener('change', function() {
                renderImages(this.files);
            });

            // Drag and drop support.
            uploadArea.addEventListener('dragover', event => {
                event.preventDefault();
                uploadArea.classList.add('border-emerald-600', 'bg-emerald-50');
            });

            uploadArea.addEventListener('dragleave', () => {
                uploadArea.classList.remove('border-emerald-600', 'bg-emerald-50');
            });

            uploadArea.addEventListener('drop', event => {
                event.preventDefault();
                uploadArea.classList.remove('border-emerald-600', 'bg-emerald-50');

                const files = event.dataTransfer.files;

                if (files.length > 5) {
                    imageCount.textContent = 'You can upload a maximum of 5 images.';
                    imageCount.className = 'mt-3 text-xs text-red-600';
                    return;
                }

                const transfer = new DataTransfer();

                Array.from(files).forEach(file => transfer.items.add(file));

                imageInput.files = transfer.files;
                renderImages(imageInput.files);
            });

            form.addEventListener('submit', () => {
                submitButton.disabled = true;
                submitButton.innerHTML =
                    '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Submitting...';
            });
        });


        document.addEventListener('DOMContentLoaded', function() {

            const county = document.getElementById('county_id');
            const subCounty = document.getElementById('sub_county_id');
            const ward = document.getElementById('ward_id');
            const area = document.getElementById('area_id');

            const urls = {
                counties: "{{ route('locations.counties') }}",
                subCounties: "{{ route('locations.subcounties', ':id') }}",
                wards: "{{ route('locations.wards', ':id') }}",
                areas: "{{ route('locations.areas', ':id') }}"
            };

            async function loadLocations(url, select, placeholder) {
                select.innerHTML = `<option value="">Loading...</option>`;
                select.disabled = true;

                try {
                    const response = await fetch(url);

                    if (!response.ok) {
                        throw new Error('Unable to load locations');
                    }

                    const locations = await response.json();

                    select.innerHTML =
                        `<option value="">${placeholder}</option>`;

                    locations.forEach(location => {
                        const option = document.createElement('option');
                        option.value = location.id;
                        option.textContent = location.name;
                        select.appendChild(option);
                    });

                    select.disabled = false;

                } catch (error) {
                    select.innerHTML =
                        `<option value="">Unable to load locations</option>`;
                    console.error(error);
                }
            }

            function resetSelect(select, placeholder) {
                select.innerHTML = `<option value="">${placeholder}</option>`;
                select.disabled = true;
            }

            // Load counties
            loadLocations(
                urls.counties,
                county,
                'Select County'
            );

            // County changed
            county.addEventListener('change', function() {
                resetSelect(subCounty, 'Select Sub-county');
                resetSelect(ward, 'Select Ward');
                resetSelect(area, 'Select Area (Optional)');

                if (!this.value) return;

                loadLocations(
                    urls.subCounties.replace(':id', this.value),
                    subCounty,
                    'Select Sub-county'
                );
            });

            // Sub-county changed
            subCounty.addEventListener('change', function() {
                resetSelect(ward, 'Select Ward');
                resetSelect(area, 'Select Area (Optional)');

                if (!this.value) return;

                loadLocations(
                    urls.wards.replace(':id', this.value),
                    ward,
                    'Select Ward'
                );
            });

            // Ward changed
            ward.addEventListener('change', function() {
                resetSelect(area, 'Select Area (Optional)');

                if (!this.value) return;

                loadLocations(
                    urls.areas.replace(':id', this.value),
                    area,
                    'Select Area (Optional)'
                );
            });

        });
    </script>
@endpush
