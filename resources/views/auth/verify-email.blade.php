
@extends('layouts.app')

@section('content')

<div class="min-h-[70vh] flex items-center justify-center px-4">

    <div class="bg-white shadow-lg rounded-2xl p-8 max-w-md w-full text-center">

        <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fa-solid fa-envelope-circle-check text-blue-600 text-3xl"></i>
        </div>

        <h2 class="text-2xl font-bold text-gray-800 mb-3">
            Verify Your Email Address
        </h2>

        <p class="text-gray-600 mb-6">
            Before accessing seller features, please verify your email address.
            Check your inbox for the verification link.
        </p>

        @if(session('status') == 'verification-link-sent')
            <div class="bg-green-50 text-green-700 p-3 rounded-lg mb-4">
                A new verification link has been sent to your email.
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <button type="submit"
                class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700">
                Resend Verification Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <button type="submit" class="text-gray-500 hover:text-gray-800">
                Logout
            </button>
        </form>

    </div>

</div>

@endsection
