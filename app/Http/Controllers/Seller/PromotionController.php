<?php
namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\Models\PromotionPackage;
use App\Models\AdPromotion;
use App\Models\MpesaPayment;
use App\Models\RewardTransaction;
use App\Services\MpesaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Throwable;

class PromotionController extends Controller
{
    public function create(Product $product)
    {
        abort_unless($product->user_id === auth()->id(), 403);

        $packages = PromotionPackage::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('seller.promotions.create', compact(
            'product',
            'packages'
        ));
    }

   
public function payWithPoints(Request $request, Product $product)
{
    abort_unless($product->user_id === auth()->id(), 403);

    $validated = $request->validate([
        'package_id' => 'required|exists:promotion_packages,id',
    ]);

    try {

        DB::transaction(function () use ($validated, $product) {

            $user = auth()->user();

            // Lock user record to prevent simultaneous point deductions
            $user = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Get active promotion package
            $package = PromotionPackage::whereKey($validated['package_id'])
                ->where('is_active', true)
                ->firstOrFail();

            // Check points balance
            if ($user->points_balance < $package->points_cost) {
                dd($user->points_balance);
                throw ValidationException::withMessages([
                    'points' => 'You do not have enough points. Please earn more points or use M-Pesa.',
                ]);
            }

            // Deduct points
            $user->decrement('points_balance', $package->points_cost);

            // Create promotion
            $promotion = AdPromotion::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'promotion_package_id' => $package->id,
                'points_used' => $package->points_cost,
                'payment_method' => 'points',
                'status' => 'active',
                'starts_at' => now(),
                'ends_at' => now()->addDays($package->duration_days),
            ]);

            // Record points transaction
            RewardTransaction::create([
                'user_id' => $user->id,
                'type' => 'promotion_debit',
                'points' => -$package->points_cost,
                'description' => 'Product promotion: ' . $product->title,
            ]);

        });

        // Redirect only after successful transaction
        return redirect()
            ->route('seller.products.index')
            ->with('success', 'Your product promotion is now active.');

    } catch (ValidationException $e) {

        // Insufficient points: transaction has already rolled back
        return back()
            ->withErrors($e->errors())
            ->withInput();

    } catch (\Throwable $e) {

        Log::error('Product promotion failed', [
            'user_id' => auth()->id(),
            'product_id' => $product->id,
            'error' => $e->getMessage(),
        ]);

        return back()->with(
            'error',
            'Failed to create'
        );
    }
}


    public function payWithMpesa(
        Request $request,
        Product $product,
        MpesaService $mpesa
    ) {
        abort_unless($product->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'package_id' => 'required|exists:promotion_packages,id',
            'phone_number' => [
                'required',
                'regex:/^(?:254|0)?[17][0-9]{8}$/',
            ],
        ]);

        $package = PromotionPackage::whereKey($validated['package_id'])
            ->where('is_active', true)
            ->firstOrFail();

        if ($package->price_kes < 1) {
            return back()->withErrors([
                'package_id' => 'This package has no M-Pesa price configured.',
            ]);
        }

        // Create a pending promotion before initiating payment.
        $promotion = AdPromotion::create([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
            'promotion_package_id' => $package->id,
            'points_used' => 0,
            'payment_method' => 'mpesa',
            'status' => 'pending',
            'starts_at' => null,
            'ends_at' => null,
        ]);

        $payment = MpesaPayment::create([
            'user_id' => auth()->id(),
            'ad_promotion_id' => $promotion->id,
            'phone_number' => $validated['phone_number'],
            'amount' => $package->price_kes,
            'status' => 'pending',
        ]);

        try {
            $response = $mpesa->stkPush(
                $validated['phone_number'],
                $package->price_kes,
                'PROMO' . $promotion->id,
                'Product promotion'
            );

            if (($response['ResponseCode'] ?? null) !== '0') {
                throw new \RuntimeException(
                    $response['ResponseDescription'] ?? 'STK Push was not accepted.'
                );
            }

            $payment->update([
                'merchant_request_id' => $response['MerchantRequestID'] ?? null,
                'checkout_request_id' => $response['CheckoutRequestID'] ?? null,
            ]);

        } catch (Throwable $e) {
            report($e);

            $payment->update([
                'status' => 'failed',
                'result_description' => 'Unable to initiate M-Pesa payment.',
            ]);

            $promotion->update(['status' => 'failed']);

            return back()->with(
                'error',
                'Unable to initiate M-Pesa payment. Please try again.'
            );
        }

        return redirect()
            ->route('seller.promotions.payment-status', $payment)
            ->with('success', 'STK Push sent. Enter your M-Pesa PIN to complete payment.');
    }

    public function paymentStatus(MpesaPayment $payment)
    {
        abort_unless($payment->user_id === auth()->id(), 403);

        return view('seller.promotions.payment-status', compact('payment'));
    }
}