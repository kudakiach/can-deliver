<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReferralController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Referral statistics
        $totalReferrals = $user->referrals()->count();

        $successfulReferrals = $user->referrals()
            ->where('status', 'rewarded')
            ->count();

        $pendingReferrals = $user->referrals()
            ->where('status', 'pending')
            ->count();

        // Points statistics
        $availablePoints = $user->points_balance;

        $totalEarned = $user->rewardTransactions()
            ->where('points', '>', 0)
            ->sum('points');

        $totalRedeemed = abs(
            $user->rewardTransactions()
                ->where('points', '<', 0)
                ->sum('points')
        );

        // Recent referrals
        $referrals = $user->referrals()
            ->with('referredUser:id,name,email')
            ->latest()
            ->take(8)
            ->get();

        // Recent reward transactions
        $transactions = $user->rewardTransactions()
            ->latest()
            ->take(8)
            ->get();

        // Referral URL
        $referralLink = route('register', [
            'ref' => $user->referral_code
        ]);

        return view('referrals.index', compact(
            'user',
            'totalReferrals',
            'successfulReferrals',
            'pendingReferrals',
            'availablePoints',
            'totalEarned',
            'totalRedeemed',
            'referrals',
            'transactions',
            'referralLink'
        ));
    }
}
