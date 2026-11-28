
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrator Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gray-100 flex items-center justify-center p-4">

    <div class="w-full max-w-5xl grid md:grid-cols-2 bg-[#047857] rounded-2xl overflow-hidden shadow-2xl">

        <!-- Branding -->
        <div class="hidden md:flex flex-col justify-between p-12 bg-[#f97316] text-white">

            <div>
                <h1 class="text-3xl font-bold">CanDeliver</h1>
                <p class="mt-2 text-orange-100">
                    Administration Portal
                </p>
            </div>

            <div>
                <h2 class="text-4xl font-bold leading-tight">
                    Manage your CanDeliver with confidence.
                </h2>

                <p class="mt-5 text-orange-100">
                    Manage sellers, customers, product listings,
                    transactions and CanDeliver activities.
                </p>
            </div>

            <p class="text-sm text-orange-100">
                © {{ date('Y') }} CanDeliver. All rights reserved.
            </p>

        </div>

        <!-- Login Form -->
        <div class="p-8 md:p-12">

            <div class="mb-10">
                <div class="w-12 h-12 rounded-xl bg-orange-500/10
                            flex items-center justify-center mb-6">
                    <span class="text-orange-500 text-2xl">♙</span>
                </div>

                <h2 class="text-2xl font-bold text-white">
                    Administrator Login
                </h2>

                <p class="text-gray-400 mt-2">
                    Sign in to access your administration panel.
                </p>
            </div>

            @if ($errors->any())
                <div class="bg-red-500/10 border border-red-500/20
                            text-red-400 p-3 rounded-lg mb-5 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf

                <div class="mb-5">
                    <label class="block text-gray-300 text-sm mb-2">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="admin@example.com"
                        class="w-full bg-[#22232a] border border-gray-700
                               rounded-lg px-4 py-3 text-white
                               focus:outline-none focus:border-orange-500"
                    >
                </div>

                <div class="mb-5">
                    <label class="block text-gray-300 text-sm mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        required
                        placeholder="Enter your password"
                        class="w-full bg-[#22232a] border border-gray-700
                               rounded-lg px-4 py-3 text-white
                               focus:outline-none focus:border-orange-500"
                    >
                </div>

                <div class="flex items-center justify-between mb-7">
                    <label class="flex items-center gap-2 text-sm text-gray-400">
                        <input type="checkbox" name="remember"
                               class="accent-orange-500">
                        Remember me
                    </label>

                    <a href="#"
                       class="text-sm text-orange-500 hover:text-orange-400">
                        Forgot password?
                    </a>
                </div>

                <button
                    type="submit"
                    class="w-full bg-orange-500 hover:bg-orange-600
                           text-white font-semibold py-3 rounded-lg
                           transition">
                    Sign In to Admin Panel
                </button>
            </form>

            <p class="text-center text-gray-500 text-xs mt-8">
                Authorized personnel only.
            </p>

        </div>
    </div>

</body>
</html>
