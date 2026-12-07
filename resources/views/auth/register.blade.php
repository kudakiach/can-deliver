
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | Marketplace</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: #FAFAF7;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center px-4 py-10">

    <div class="w-full max-w-md">

        <!-- Logo -->
        <div class="text-center mb-8">
            <div class=" w-full flex m-auto"><img class="m-auto justify-center" src="storage/logo.png" alt="logo" width="120" height="120" /></div>
            
            <h1 class="text-2xl font-bold text-stone-900 mt-6">
                Create your account
            </h1>

            <p class="text-stone-500 mt-2">
                Join our marketplace and start discovering great deals.
            </p>
        </div>

        <!-- Registration Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-stone-200 p-7">

            @if(session('success'))
                <div class="bg-green-50 text-green-700 p-3 rounded-lg mb-5 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 text-red-700 p-3 rounded-lg mb-5 text-sm">
                    <p class="font-semibold mb-1">
                        Please correct the following:
                    </p>

                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <!-- Full Name -->
                <div>
                    <label for="name"
                           class="block text-sm font-semibold text-stone-700 mb-2">
                        Full name
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter your full name"
                        required
                        autocomplete="name"
                        class="w-full rounded-lg border border-stone-300 px-4 py-3
                               focus:outline-none focus:ring-2 focus:ring-emerald-600
                               @error('name') border-red-500 @enderror"
                    >

                    @error('name')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email"
                           class="block text-sm font-semibold text-stone-700 mb-2">
                        Email address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="you@example.com"
                        required
                        autocomplete="email"
                        class="w-full rounded-lg border border-stone-300 px-4 py-3
                               focus:outline-none focus:ring-2 focus:ring-emerald-600
                               @error('email') border-red-500 @enderror"
                    >

                    @error('email')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

               <!-- Phone Number -->
                <div>
                    <label for="phone_number"
                        class="block text-sm font-semibold text-stone-700 mb-2">
                        Phone number
                    </label>

                    <input
                        type="tel"
                        id="phone_number"
                        name="phone_number"
                        value="{{ old('phone_number') }}"
                        placeholder="e.g. 0712345678"
                        required
                        autocomplete="tel"
                        class="w-full rounded-lg border border-stone-300 px-4 py-3
                            focus:outline-none focus:ring-2 focus:ring-emerald-600
                            @error('phone_number') border-red-500 @enderror"
                    >

                    @error('phone_number')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password"
                           class="block text-sm font-semibold text-stone-700 mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="At least 8 characters"
                        required
                        autocomplete="new-password"
                        class="w-full rounded-lg border border-stone-300 px-4 py-3
                               focus:outline-none focus:ring-2 focus:ring-emerald-600"
                    >
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation"
                           class="block text-sm font-semibold text-stone-700 mb-2">
                        Confirm password
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Enter your password again"
                        required
                        autocomplete="new-password"
                        class="w-full rounded-lg border border-stone-300 px-4 py-3
                               focus:outline-none focus:ring-2 focus:ring-emerald-600"
                    >
                </div>

                <!-- Terms -->
                <div class="flex items-start gap-2">
                    <input
                        type="checkbox"
                        id="terms"
                        required
                        class="mt-1 accent-emerald-700"
                    >

                    <label for="terms" class="text-sm text-stone-600">
                        I agree to the marketplace terms and conditions.
                    </label>
                </div>

                <input
                    type="hidden"
                    name="referral_code"
                    value="{{ old('referral_code', request('ref')) }}"
                >

                <!-- Submit -->
                <button
                    type="submit"
                    class="w-full bg-emerald-700 hover:bg-emerald-800
                           text-white font-semibold py-3 rounded-lg
                           transition duration-200">
                    Create Account
                </button>
            </form>

            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-stone-200"></div>
                </div>
                <div class="relative flex justify-center">
                    <span class="bg-white px-3 text-sm text-stone-400">
                        Already have an account?
                    </span>
                </div>
            </div>

            <a href="{{ route('login') }}"
               class="block text-center border border-emerald-700
                      text-emerald-700 hover:bg-emerald-50
                      font-semibold py-3 rounded-lg transition">
                Sign in
            </a>
        </div>

        <p class="text-center text-xs text-stone-400 mt-6">
            &copy; {{ date('Y') }} Marketplace. All rights reserved.
        </p>

    </div>

</body>
</html>
