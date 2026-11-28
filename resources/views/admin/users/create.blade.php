
@extends('layouts.admin')

@section('title', 'Create User')
@section('page-title', 'Create New User')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('admin.users.index') }}"
           class="text-sm text-primary hover:underline">
            &larr; Back to users
        </a>

        <h2 class="text-2xl font-bold text-ink mt-3">
            Create New User
        </h2>

        <p class="text-sm text-stone-500 mt-1">
            Register a customer, seller or administrator.
        </p>
    </div>

    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700
                    rounded-xl p-4 mb-5">
            <p class="font-semibold mb-2">
                Please correct the following errors:
            </p>

            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700
                    rounded-xl p-4 mb-5">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('admin.users.store') }}"
          method="POST"
          class="bg-white border border-stone-200 rounded-2xl p-6">

        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            {{-- Name --}}
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-ink mb-2">
                    Full Name *
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    maxlength="255"
                    placeholder="Enter user's full name"
                    class="w-full border border-stone-200 rounded-lg
                           px-4 py-3 text-sm outline-none
                           focus:ring-2 focus:ring-primary"
                >
            </div>

            {{-- Email --}}
            <div>
                <label class="block text-sm font-semibold text-ink mb-2">
                    Email Address *
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    placeholder="example@email.com"
                    class="w-full border border-stone-200 rounded-lg
                           px-4 py-3 text-sm outline-none
                           focus:ring-2 focus:ring-primary"
                >
            </div>

            {{-- Phone --}}
            <div>
                <label class="block text-sm font-semibold text-ink mb-2">
                    Phone Number
                </label>

                <input
                    type="text"
                    name="phone_number"
                    value="{{ old('phone_number') }}"
                    placeholder="e.g. 0712345678"
                    class="w-full border border-stone-200 rounded-lg
                           px-4 py-3 text-sm outline-none
                           focus:ring-2 focus:ring-primary"
                >
            </div>

            {{-- Role --}}
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-ink mb-2">
                    Assign User Role *
                </label>

                <select
                    name="role"
                    required
                    class="w-full border border-stone-200 rounded-lg
                           px-4 py-3 text-sm bg-white
                           focus:ring-2 focus:ring-primary"
                >
                    <option value="">Select a role</option>

                    @foreach($roles as $role)
                        <option value="{{ $role->name }}"
                            {{ old('role') === $role->name ? 'selected' : '' }}>
                            {{ ucfirst($role->name) }}
                        </option>
                    @endforeach

                </select>

                <p class="text-xs text-stone-500 mt-2">
                    Administrator accounts have access to the admin panel.
                </p>
            </div>

            {{-- Password --}}
            <div>
                <label class="block text-sm font-semibold text-ink mb-2">
                    Password *
                </label>

                <input
                    type="password"
                    name="password"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    placeholder="Minimum 8 characters"
                    class="w-full border border-stone-200 rounded-lg
                           px-4 py-3 text-sm outline-none
                           focus:ring-2 focus:ring-primary"
                >
            </div>

            {{-- Confirm password --}}
            <div>
                <label class="block text-sm font-semibold text-ink mb-2">
                    Confirm Password *
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    placeholder="Repeat password"
                    class="w-full border border-stone-200 rounded-lg
                           px-4 py-3 text-sm outline-none
                           focus:ring-2 focus:ring-primary"
                >
            </div>

        </div>

        <div class="mt-6 bg-emerald-50 border border-emerald-100
                    rounded-xl p-4">
            <p class="text-sm text-emerald-800 font-medium">
                Account creation notification
            </p>

            <p class="text-xs text-emerald-700 mt-1">
                The new user will receive an email containing a secure
                link to set their password.
            </p>
        </div>

        <div class="flex flex-wrap justify-end gap-3 mt-6">

            <a href="{{ route('admin.users.index') }}"
               class="px-5 py-3 rounded-lg border border-stone-200
                      text-stone-600 text-sm font-semibold">
                Cancel
            </a>

            <button
                type="submit"
                class="px-6 py-3 rounded-lg bg-primary text-white
                       text-sm font-semibold hover:bg-emerald-800">
                Create User
            </button>

        </div>

    </form>

</div>

@endsection
