
@extends('layouts.app')

@section('content')

<div class="min-h-screen flex items-center justify-center px-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">

        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900">
                Forgot Password?
            </h2>

            <p class="text-gray-500 mt-2">
                Enter your email address and we'll send you a password reset link.
            </p>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">
                    Email Address
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500"
                    placeholder="you@example.com">
            </div>

            <button
                type="submit"
                class="w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold hover:bg-indigo-700">
                Send Password Reset Link
            </button>
        </form>

        <div class="text-center mt-6 py-5">
            <a href="{{ route('login') }}"
               class="text-indigo-600 hover:underline text-sm">
                Back to Login
            </a>
        </div>

    </div>

</div>

@endsection
