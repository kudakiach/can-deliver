<?php
namespace App\Http\Controllers;

use App\Models\MpesaPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MpesaCallbackController extends Controller
{
    public function handle(Request $request)
    {
        $callback = $request->input('Body.stkCallback');

        if (!$callback || empty($callback['CheckoutRequestID'])) {
            Log::warning('Invalid M-Pesa callback received.');
            return response()->json(['ResultCode' => 1]);
        }

        $payment = MpesaPayment::where(
            'checkout_request_id',
            $callback['CheckoutRequestID']
        )->first();

        if (!$payment) {
            Log::warning('M-Pesa callback has no matching payment.', [
                'checkout_request_id' => $callback['CheckoutRequestID'],
            ]);

            return response()->json(['ResultCode' => 0]);
        }

        DB::transaction(function () use ($payment, $callback) {

            $payment = MpesaPayment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Callbacks can be duplicated. Never process a completed
            // or failed payment a second time.
            if ($payment->status !== 'pending') {
                return;
            }

            $resultCode = (int) ($callback['ResultCode'] ?? -1);

            $payment->update([
                'callback_response' => $callback,
                'result_description' => $callback['ResultDesc'] ?? null,
            ]);

            if ($resultCode !== 0) {
                $payment->update(['status' => 'failed']);

                $payment->promotion()->update([
                    'status' => 'failed',
                ]);

                return;
            }

            $metadata = collect(
                data_get($callback, 'CallbackMetadata.Item', [])
            )->keyBy('Name');

            $amount = (int) data_get($metadata, 'Amount.Value', 0);
            $receipt = data_get($metadata, 'MpesaReceiptNumber.Value');

            // Do not activate a promotion unless the callback's
            // amount and receipt match the expected payment.
            if ($amount !== (int) $payment->amount || !$receipt) {
                Log::warning('M-Pesa callback amount/receipt mismatch.', [
                    'payment_id' => $payment->id,
                    'received_amount' => $amount,
                ]);

                return;
            }

            $promotion = $payment->promotion()
                ->lockForUpdate()
                ->firstOrFail();

            $package = $promotion->package;

            if (!$package) {
                Log::error('Promotion package missing.', [
                    'promotion_id' => $promotion->id,
                ]);
                return;
            }

            $payment->update([
                'status' => 'completed',
                'mpesa_receipt_number' => $receipt,
                'paid_at' => now(),
            ]);

            $promotion->update([
                'status' => 'active',
                'starts_at' => now(),
                'ends_at' => now()->addDays($package->duration_days),
            ]);
        });

        return response()->json([
            'ResultCode' => 0,
            'ResultDesc' => 'Callback processed',
        ]);
    }
}