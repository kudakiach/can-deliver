
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | canDeliver</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#FAFAF7] min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">

        <h2 class="text-2xl font-bold text-[#1C1917] mb-2">
            Set your password
        </h2>

        <p class="text-gray-500 mb-6">
            Enter your new password below.
        </p>

        @if (session('status'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $token ?? '' }}">

            <div class="mb-4">
                <label class="block mb-2">Email address</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email', $email ?? request('email')) }}"
                    required
                    class="w-full border rounded-lg p-3"
                >
            </div>

            <div class="mb-4">
                <label class="block mb-2">New password</label>
                <input
                    type="password"
                    name="password"
                    required
                    minlength="8"
                    class="w-full border rounded-lg p-3"
                >
            </div>

            <div class="mb-6">
                <label class="block mb-2">Confirm password</label>
                <input
                    type="password"
                    name="password_confirmation"
                    required
                    minlength="8"
                    class="w-full border rounded-lg p-3"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-[#047857] text-white p-3 rounded-lg hover:bg-emerald-800"
            >
                Reset Password
            </button>
        </form>

    </div>

</body>
</html>
