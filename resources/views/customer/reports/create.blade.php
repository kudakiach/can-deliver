@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto p-6">

    <div class="bg-white rounded-xl shadow-sm border p-6">

        <h1 class="text-2xl font-bold text-gray-800">
            Report {{ ucfirst($type) }}
        </h1>

        <p class="text-gray-500 mt-2 mb-6">
            Help us keep our marketplace safe.
            Please explain why you are reporting this {{ $type }}.
        </p>

        @if($errors->any())
            <div class="bg-red-50 text-red-600 p-3 rounded-lg mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        @if($type === 'product')
            <div class="bg-gray-50 rounded-lg p-4 mb-5">
                <p class="font-semibold">
                    {{ $target->name }}
                </p>
                <p class="text-sm text-gray-500">
                    Product ID: {{ $target->id }}
                </p>
            </div>
        @else
            <div class="bg-gray-50 rounded-lg p-4 mb-5">
                <p class="font-semibold">
                    {{ $target->name }}
                </p>
                <p class="text-sm text-gray-500">
                    Seller account
                </p>
            </div>
        @endif

        <form method="POST"
              action="{{ route('customer.reports.store') }}">

            @csrf

            <input type="hidden" name="report_type"
                   value="{{ $type }}">

            <input type="hidden" name="reported_user_id"
                   value="{{ $type === 'product' ? $target->user_id : $target->id }}">

            @if($type === 'product')
                <input type="hidden" name="product_id"
                       value="{{ $target->id }}">
            @endif

            <div class="mb-5">
                <label class="block font-medium mb-2">
                    Reason for reporting
                </label>

                <select name="reason" required
                        class="w-full border rounded-lg p-3">

                    <option value="">Select a reason</option>

                    @foreach($reasons as $reason)
                        <option value="{{ $reason }}"
                            @selected(old('reason') === $reason)>
                            {{ $reason }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="mb-6">
                <label class="block font-medium mb-2">
                    Additional information
                </label>

                <textarea name="description"
                          rows="5"
                          maxlength="2000"
                          class="w-full border rounded-lg p-3"
                          placeholder="Describe the problem...">{{ old('description') }}</textarea>
            </div>

            <button type="submit"
                    class="w-full bg-amber-500 hover:bg-amber-600
                           text-white font-semibold p-3 rounded-lg">
                Submit Report
            </button>

        </form>

    </div>

</div>
@endsection
