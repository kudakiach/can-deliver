<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\AdPromotion;
use App\Models\RewardTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PromotionController extends Controller
{



    public function redeem(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'package' => ['required', 'in:basic,standard,premium,featured'],
        ]);

        $packages = [
            'basic' => [
                'points' => 200,
                'days' => 3,
            ],
            'standard' => [
                'points' => 500,
                'days' => 7,
            ],
            'premium' => [
                'points' => 1000,
                'days' => 14,
            ],
            'featured' => [
                'points' => 2000,
                'days' => 30,
            ],
        ];

        $package = $packages[$request->package];

        DB::transaction(function () use ($request, $package) {

            $user = auth()->user();

            $user = \App\Models\User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $product = Product::where('id', $request->product_id)
                ->where('user_id', $user->id)
                ->firstOrFail();

            if ($user->points_balance < $package['points']) {
                return back()->with(
                    'fail',
                    'You do not have enough Points.'
                );
            }

            // Deduct points
            $user->decrement('points_balance', $package['points']);

            // Record transaction
            RewardTransaction::create([
                'user_id' => $user->id,
                'type' => 'promotion_debit',
                'points' => -$package['points'],
                'description' => 'Product promotion: ' . $request->package,
            ]);

            // Create promotion
            AdPromotion::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'points_used' => $package['points'],
                'status' => 'pending',
                'starts_at' => now(),
                'ends_at' => now()->addDays($package['days']),
            ]);
        });

        return back()->with(
            'success',
            'Your promotion request has been submitted successfully.'
        );
    }
}