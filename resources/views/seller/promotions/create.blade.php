@extends('layouts.seller')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-[#1C1917]">
            Promote Your Product
        </h1>
        <p class="text-stone-500 mt-1">
            Increase your product's visibility and reach more customers.
        </p>
    </div>

    <div class="bg-white rounded-2xl border p-5 mb-8 flex gap-4 items-center">
        <div>
            <h2 class="font-semibold">{{ $product->title }}</h2>
            <p class="text-sm text-stone-500">
                KSh {{ number_format($product->price) }}
            </p>
        </div>
    </div>

    @if(session('error'))
        <div class="bg-red-50 text-red-700 p-4 rounded-xl mb-5">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 text-red-700 p-4 rounded-xl mb-5">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid md:grid-cols-3 gap-5">

        @forelse($packages as $package)

            <div class="bg-white rounded-2xl border p-6 shadow-sm
                        hover:border-emerald-600 transition">

                <h2 class="text-xl font-bold">
                    {{ $package->name }}
                </h2>

                <p class="text-stone-500 text-sm mt-2">
                    {{ $package->description }}
                </p>

                <div class="my-6">
                    <p class="text-3xl font-bold text-[#047857]">
                        {{ number_format($package->points_cost) }}
                        <span class="text-sm font-medium">points</span>
                    </p>

                    <p class="text-stone-500 text-sm mt-1">
                        or KSh {{ number_format($package->price_kes) }}
                    </p>

                    <p class="text-sm mt-3">
                        <i class="fa-regular fa-clock text-[#047857]"></i>
                        {{ $package->duration_days }} days promotion
                    </p>
                </div>

                {{-- Pay with points --}}
                <form method="POST"
                      action="{{ route('seller.promotions.points', $product) }}"
                      class="mb-3">

                    @csrf

                    <input type="hidden"
                           name="package_id"
                           value="{{ $package->id }}">

                    <button class="w-full bg-[#047857] text-white
                                   py-3 rounded-xl font-semibold
                                   hover:bg-emerald-800">
                        <i class="fa-solid fa-coins mr-2"></i>
                        Pay with Points
                    </button>
                </form>

                {{-- Pay with M-Pesa --}}
                <form method="POST"
                      action="{{ route('seller.promotions.mpesa', $product) }}"
                      class="space-y-3">

                    @csrf

                    <input type="hidden"
                           name="package_id"
                           value="{{ $package->id }}">

                    <input type="tel"
                           name="phone_number"
                           required
                           placeholder="M-Pesa number e.g. 0712345678"
                           class="w-full rounded-xl border-stone-300">

                    <button class="w-full bg-[#F59E0B] text-white
                                   py-3 rounded-xl font-semibold
                                   hover:bg-amber-600">
                        <i class="fa-solid fa-mobile-screen-button mr-2"></i>
                        Pay with M-Pesa
                    </button>
                </form>

            </div>

        @empty

            <div class="md:col-span-3 text-center py-10 text-stone-500">
                No advertising packages are currently available.
            </div>

        @endforelse

    </div>

    <div class="mt-8 bg-emerald-50 rounded-xl p-5">
        <p class="font-semibold text-[#047857]">
            Your points balance
        </p>

        <p class="text-2xl font-bold text-[#1C1917] mt-1">
            {{ number_format(auth()->user()->points_balance) }} points
        </p>
    </div>

</div>
@endsection