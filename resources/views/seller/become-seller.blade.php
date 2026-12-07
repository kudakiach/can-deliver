<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Become a Seller | Marketplace</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#047857',
                        accent: '#F59E0B',
                        soft: '#D1FAE5',
                        ink: '#1C1917',
                        page: '#FAFAF7',
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-page text-ink min-h-screen">

    <div class="max-w-4xl mx-auto px-4 py-10">

        <div class="mb-8">
            <a href="{{ url('/') }}" class="text-sm text-primary hover:underline">
                <i class="fa fa-arrow-left"></i> Back to marketplace
            </a>

            <div class="mt-6">
                <span
                    class="inline-flex items-center px-3 py-1 rounded-full bg-soft text-primary text-xs font-semibold">
                    SELLER REGISTRATION
                </span>

                <h1 class="text-3xl font-bold mt-3">
                    Become a Seller
                </h1>

                <p class="text-stone-600 mt-2">
                    Create your seller profile and start listing products on our marketplace.
                </p>
            </div>
        </div>

        @if (session('error'))
            <div class="mb-5 p-4 rounded-lg bg-red-50 text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 p-4 rounded-lg bg-red-50 text-red-700">
                <p class="font-semibold mb-2">Please correct the following:</p>
                <ul class="list-disc ml-5 text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('customer.onboarding.store') }}" method="POST" enctype="multipart/form-data"
            class="bg-white border border-stone-200 rounded-2xl shadow-sm p-6 md:p-8">

            @csrf

            {{-- Seller type --}}
            <div class="mb-8">
                <h2 class="text-lg font-semibold mb-1">Seller type</h2>

                <p class="text-sm text-stone-500 mb-4">
                    Are you selling as an individual or representing a business?
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <label
                        class="seller-type-option border rounded-xl p-4 cursor-pointer hover:border-primary transition">
                        <input type="radio" name="seller_type" value="individual" class="seller-type-radio"
                            {{ old('seller_type', 'individual') === 'individual' ? 'checked' : '' }}>

                        <div class="mt-3">
                            <div class="font-semibold">Individual seller</div>
                            <p class="text-sm text-stone-500 mt-1">
                                I am selling products in my personal capacity.
                            </p>
                        </div>
                    </label>

                    <label
                        class="seller-type-option border rounded-xl p-4 cursor-pointer hover:border-primary transition">
                        <input type="radio" name="seller_type" value="business" class="seller-type-radio"
                            {{ old('seller_type') === 'business' ? 'checked' : '' }}>

                        <div class="mt-3">
                            <div class="font-semibold">Business seller</div>
                            <p class="text-sm text-stone-500 mt-1">
                                I am selling on behalf of a business or shop.
                            </p>
                        </div>
                    </label>

                </div>
            </div>

            {{-- Business name --}}
            <div id="businessNameSection" class="mb-6 {{ old('seller_type') === 'business' ? '' : 'hidden' }}">

                <label class="block text-sm font-medium mb-2">
                    Business name <span class="text-red-500">*</span>
                </label>

                <input type="text" name="business_name" value="{{ old('business_name') }}"
                    placeholder="Enter your business or shop name"
                    class="w-full border border-stone-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary focus:outline-none">

                @error('business_name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="border-t border-stone-200 my-8"></div>

            {{-- Profile information --}}
            <div class="mb-8">
                <h2 class="text-lg font-semibold mb-1">Profile information</h2>
                <p class="text-sm text-stone-500 mb-5">
                    Tell buyers who you are and what you sell.
                </p>

                {{-- Profile photo --}}
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-3">
                        Profile photo
                    </label>

                    <div class="flex items-center gap-5">
                        <div
                            class="w-20 h-20 rounded-full bg-stone-100 overflow-hidden flex items-center justify-center border">
                            <img id="photoPreview" src="" alt="Profile preview"
                                class="hidden w-full h-full object-cover">

                            <span id="photoPlaceholder" class="text-3xl text-stone-400">
                                <i class="fa fa-user"></i>
                            </span>
                        </div>

                        <div>
                            <input type="file" name="profile_photo" id="profilePhoto"
                                accept="image/jpeg,image/png,image/webp" class="block text-sm text-stone-600">

                            <p class="text-xs text-stone-500 mt-2">
                                JPG, PNG or WEBP. Maximum 2MB.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Display name --}}
                <div class="mb-5">
                    <label class="block text-sm font-medium mb-2">
                        Display name <span class="text-red-500">*</span>
                    </label>

                    <input type="text" name="display_name" value="{{ old('display_name') }}" required
                        placeholder="How buyers will see your name"
                        class="w-full border border-stone-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary focus:outline-none">

                    <p class="text-xs text-stone-500 mt-1">
                        This name will appear on your seller profile and product listings.
                    </p>
                </div>

                {{-- Bio --}}
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Seller bio
                    </label>

                    <textarea name="bio" rows="4" maxlength="1000"
                        placeholder="Tell buyers about yourself, your shop or the products you offer..."
                        class="w-full border border-stone-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary focus:outline-none">{{ old('bio') }}</textarea>

                    <p class="text-xs text-stone-500 mt-1">
                        Maximum 1,000 characters.
                    </p>
                </div>
            </div>

            <div class="border-t border-stone-200 my-8"></div>

            {{-- Contact information --}}
            <div class="mb-8">
                <h2 class="text-lg font-semibold mb-1">Contact information</h2>

                <p class="text-sm text-stone-500 mb-5">
                    These are the contact details buyers can use to reach you.
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Public phone number <span class="text-red-500">*</span>
                        </label>

                        <input type="tel" name="public_phone" value="{{ old('public_phone') }}" required
                            placeholder="0712345678"
                            class="w-full border border-stone-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            WhatsApp number
                        </label>

                        <input type="tel" name="whatsapp_number" value="{{ old('whatsapp_number') }}"
                            placeholder="0712345678"
                            class="w-full border border-stone-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary focus:outline-none">
                    </div>

                </div>

                {{-- Preferred contact methods --}}
                <div class="mt-6">
                    <label class="block text-sm font-medium mb-3">
                        Preferred contact methods <span class="text-red-500">*</span>
                    </label>

                    <p class="text-sm text-stone-500 mb-3">
                        Select how buyers should contact you.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">

                        @php
                            $contactMethods = old('preferred_contact_methods', ['phone', 'whatsapp']);
                        @endphp

                        <label
                            class="flex items-center gap-3 border rounded-lg p-4 cursor-pointer hover:border-primary">
                            <input type="checkbox" name="preferred_contact_methods[]" value="phone"
                                class="text-primary focus:ring-primary"
                                {{ in_array('phone', $contactMethods) ? 'checked' : '' }}>

                            <span class="text-sm font-medium">
                                <i class="fa fa-phone text-primary mr-1"></i>
                                Phone call
                            </span>
                        </label>

                        <label
                            class="flex items-center gap-3 border rounded-lg p-4 cursor-pointer hover:border-primary">
                            <input type="checkbox" name="preferred_contact_methods[]" value="whatsapp"
                                class="text-primary focus:ring-primary"
                                {{ in_array('whatsapp', $contactMethods) ? 'checked' : '' }}>

                            <span class="text-sm font-medium">
                                <i class="fab fa-whatsapp text-green-600 mr-1"></i>
                                WhatsApp
                            </span>
                        </label>

                        <label
                            class="flex items-center gap-3 border rounded-lg p-4 cursor-pointer hover:border-primary">
                            <input type="checkbox" name="preferred_contact_methods[]" value="message"
                                class="text-primary focus:ring-primary"
                                {{ in_array('message', $contactMethods) ? 'checked' : '' }}>

                            <span class="text-sm font-medium">
                                <i class="fa fa-comment text-primary mr-1"></i>
                                Marketplace message
                            </span>
                        </label>

                    </div>
                </div>
            </div>

            <div class="border-t border-stone-200 my-8"></div>

            {{-- Location --}}
            <div class="md:col-span-2">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-map-marker-alt text-emerald-600 mr-2"></i>
                    Business Location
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

                <select name="area_id" id="area_id" disabled class="w-full rounded-lg border border-gray-300 p-3">
                    <option value="">Select Area (Optional)</option>
                </select>
                @error('area_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit --}}
            <div class="border-t border-stone-200 pt-6">

                <p class="text-xs text-stone-500 mb-5">
                    By creating a seller profile, you agree to provide accurate information
                    and follow the marketplace seller guidelines.
                </p>

                <div class="flex flex-col sm:flex-row gap-3">
                    <button type="submit"
                        class="flex-1 bg-primary hover:bg-emerald-800 text-white font-semibold rounded-lg px-6 py-3 transition">
                        Create Seller Account
                        <i class="fa fa-arrow-right ml-2"></i>
                    </button>

                    <a href="{{ url('/') }}"
                        class="text-center border border-stone-300 hover:bg-stone-50 rounded-lg px-6 py-3 font-medium">
                        Cancel
                    </a>
                </div>

            </div>

        </form>

    </div>

    <script>
        // Show or hide business name based on seller type.
        const sellerTypeInputs = document.querySelectorAll('.seller-type-radio');
        const businessNameSection = document.getElementById('businessNameSection');
        const businessNameInput = document.querySelector('[name="business_name"]');

        function toggleBusinessName() {
            const selected = document.querySelector('.seller-type-radio:checked');

            if (selected && selected.value === 'business') {
                businessNameSection.classList.remove('hidden');
                businessNameInput.required = true;
            } else {
                businessNameSection.classList.add('hidden');
                businessNameInput.required = false;
            }
        }

        sellerTypeInputs.forEach(input => {
            input.addEventListener('change', toggleBusinessName);
        });

        toggleBusinessName();

        // Profile photo preview.
        const profilePhoto = document.getElementById('profilePhoto');
        const photoPreview = document.getElementById('photoPreview');
        const photoPlaceholder = document.getElementById('photoPlaceholder');

        profilePhoto.addEventListener('change', function() {
            const file = this.files[0];

            if (!file) {
                photoPreview.classList.add('hidden');
                photoPlaceholder.classList.remove('hidden');
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Profile photo must not exceed 2MB.');
                this.value = '';
                return;
            }

            photoPreview.src = URL.createObjectURL(file);
            photoPreview.classList.remove('hidden');
            photoPlaceholder.classList.add('hidden');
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

</body>

</html>
