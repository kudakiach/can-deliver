@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10">

    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-bold text-[#1C1917]">
                Advertising Packages
            </h1>
            <p class="text-stone-500">
                Configure the points customers and sellers use to promote listings.
            </p>
        </div>

        <a href="{{ route('admin.referrals.index') }}"
           class="text-[#047857] font-semibold">
            Back to Referrals
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border p-6 mb-8">
        <h2 class="font-bold text-lg mb-5">Create Package</h2>

        <form method="POST"
              action="{{ route('admin.promotion-packages.store') }}"
              class="grid md:grid-cols-2 gap-5">

            @csrf

            <div>
                <label class="block text-sm font-medium mb-2">Package Name</label>
                <input name="name" required
                       class="w-full rounded-xl border-stone-300"
                       placeholder="Basic Promotion">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Points Cost</label>
                <input name="points_cost" type="number" min="1" required
                       class="w-full rounded-xl border-stone-300">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">
                    M-Pesa Price (KSh)
                </label>

                <input name="price_kes"
                    type="number"
                    min="1"
                    required
                    class="w-full rounded-xl border-stone-300">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Duration (days)</label>
                <input name="duration_days" type="number" min="1" required
                       class="w-full rounded-xl border-stone-300">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Display Order</label>
                <input name="sort_order" type="number" min="0" value="0"
                       class="w-full rounded-xl border-stone-300">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Description</label>
                <textarea name="description" rows="3"
                          class="w-full rounded-xl border-stone-300"></textarea>
            </div>

            <div>
                <button class="bg-[#047857] text-white px-6 py-3 rounded-xl font-semibold">
                    Create Package
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border p-6">
        <h2 class="font-bold text-lg mb-5">Existing Packages</h2>

        <div class="space-y-4">
            @foreach($packages as $package)
                <form method="POST"
                      action="{{ route('admin.promotion-packages.update', $package) }}"
                      class="border rounded-xl p-4 grid md:grid-cols-5 gap-4 items-end">

                    @csrf
                    @method('PUT')

                    <div>
                        <label class="text-xs text-stone-500">Name</label>
                        <input name="name" value="{{ $package->name }}"
                               class="w-full rounded-lg border-stone-300">
                    </div>

                    <div>
                        <label class="text-xs text-stone-500">Points</label>
                        <input name="points_cost" type="number" min="1"
                               value="{{ $package->points_cost }}"
                               class="w-full rounded-lg border-stone-300">
                    </div>

                    <div>
                        <label class="text-xs text-stone-500">Mpesa Amount</label>
                        <input name="points_cost" type="number" min="1"
                               value="{{ $package->points_cost }}"
                               class="w-full rounded-lg border-stone-300">
                    </div>

                    <div>
                        <label class="text-xs text-stone-500">Duration (days)</label>
                        <input name="duration_days" type="number" min="1"
                               value="{{ $package->duration_days }}"
                               class="w-full rounded-lg border-stone-300">
                    </div>

                    <div>
                        <input type="hidden" name="is_active" value="0">
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" name="is_active" value="1"
                                   @checked($package->is_active)>
                            Active
                        </label>
                    </div>

                    <button class="bg-[#047857] text-white rounded-lg px-4 py-2">
                        Save
                    </button>
                </form>
            @endforeach
        </div>
    </div>

</div>
@endsection