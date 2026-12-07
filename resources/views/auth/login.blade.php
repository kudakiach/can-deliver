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
               Welcome Back.
            </h1>

            <p class="text-stone-500 mt-2">
                We are happy to have you back.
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
            <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded mb-6">
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition">
            </div>

            <div>
               <button
                    type="submit"
                    class="w-full bg-emerald-700 hover:bg-emerald-800
                           text-white font-semibold py-3 rounded-lg
                           transition duration-200">
                   Login
                </button>
            </div>
        </form>

            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-stone-200"></div>
                </div>
                <div class="relative flex justify-center">
                    <span class="bg-white px-3 text-sm text-stone-400">
                        Dont have an account?
                    </span>
                </div>
                
            </div>

            <a href="{{ route('register') }}"
               class="block text-center border border-emerald-700
                      text-emerald-700 hover:bg-emerald-50
                      font-semibold py-3 rounded-lg transition">
                Sign Up
            </a>

            <div class="mt-4 text-center py-5">

    <p class="text-sm text-gray-600">
        Haven't verified your email yet?
    </p>

    <button
        type="button"
        onclick="document.getElementById('resendVerification').classList.toggle('hidden')"
        class="text-indigo-600 hover:underline font-medium mt-3">
        Resend verification link
    </button>

    <form
        id="resendVerification"
        action="{{ route('verification.resend') }}"
        method="POST"
        class="hidden mt-4">

        @csrf

        <input
            type="email"
            name="email"
            placeholder="Enter your registered email"
            value="{{ old('email') }}"
            required
            class="w-full border rounded-lg px-4 py-2">

        <button
            type="submit"
            class="w-full mt-3 bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700">
            Send verification link
        </button>

    </form>

</div>

            <div class="flex justify-end mb-4 py-5">
    <a href="{{ route('password.request') }}"
       class="text-sm text-indigo-600 hover:underline">
        Forgot password?
    </a>
</div>
        </div>

        <p class="text-center text-xs text-stone-400 mt-6">
            &copy; {{ date('Y') }} Marketplace. All rights reserved.
        </p>

    </div>

</body>
</html>
