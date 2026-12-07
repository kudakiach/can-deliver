@extends('layouts.seller')

@section('content')
<div class="max-w-xl mx-auto px-4 py-16">

    <div class="bg-white border rounded-2xl shadow-sm p-8 text-center">

        @if($payment->status === 'completed')

            <div class="text-emerald-600 text-5xl mb-5">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <h1 class="text-2xl font-bold">Payment Successful</h1>

            <p class="text-stone-500 mt-3">
                Your product promotion is now active.
            </p>

            <p class="mt-5 text-sm">
                M-Pesa Receipt:
                <strong>{{ $payment->mpesa_receipt_number }}</strong>
            </p>

        @elseif($payment->status === 'failed')

            <div class="text-red-600 text-5xl mb-5">
                <i class="fa-solid fa-circle-xmark"></i>
            </div>

            <h1 class="text-2xl font-bold">Payment Failed</h1>

            <p class="text-stone-500 mt-3">
                {{ $payment->result_description ?? 'Your payment was not completed.' }}
            </p>

        @else

            <div class="text-amber-500 text-5xl mb-5">
                <i class="fa-solid fa-clock"></i>
            </div>

            <h1 class="text-2xl font-bold">Waiting for Payment</h1>

            <p class="text-stone-500 mt-3">
                Please check your phone and enter your M-Pesa PIN.
                This page will update when we receive payment confirmation.
            </p>

            <p class="text-sm text-stone-400 mt-4">
                Payment reference: {{ $payment->id }}
            </p>

            <button onclick="window.location.reload()"
                    class="mt-6 bg-[#047857] text-white px-6 py-3 rounded-xl">
                Check Payment Status
            </button>

        @endif

        <a href="{{ route('seller.products.index') }}"
           class="block mt-6 text-[#047857] font-semibold">
            Back to My Products
        </a>

    </div>
</div>
@endsection