<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Referral;
use App\Models\RewardTransaction;
use App\Models\ReferralProgramSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReferralManagementController extends Controller
{
    public function index()
    {
        $settings = ReferralProgramSetting::current();

        $totalReferrals = Referral::count();

        $successfulReferrals = Referral::where(
            'status',
            'rewarded'
        )->count();

        $pendingReferrals = Referral::where(
            'status',
            'pending'
        )->count();

        $rejectedReferrals = Referral::where(
            'status',
            'rejected'
        )->count();

        $totalPointsAwarded = RewardTransaction::where(
            'type',
            'referral_bonus'
        )->where('points', '>', 0)->sum('points');

        $totalPointsRedeemed = abs(
            RewardTransaction::where(
                'type',
                'promotion_debit'
            )->where('points', '<', 0)->sum('points')
        );

        $topReferrers = User::withCount([
            'referralsMade as referrals_count',
            'referralsMade as successful_referrals_count' => function ($query) {
                $query->where('status', 'rewarded');
            },
        ])
            ->orderByDesc('successful_referrals_count')
            ->limit(10)
            ->get();

        $referrals = Referral::with([
            'referrer',
            'referredUser',
        ])
            ->latest()
            ->paginate(15);

        $suspiciousReferrals = Referral::with([
            'referrer',
            'referredUser',
        ])
            ->whereNotNull('flagged_at')
            ->latest('flagged_at')
            ->limit(10)
            ->get();

        return view('admin.referrals.index', compact(
            'settings',
            'totalReferrals',
            'successfulReferrals',
            'pendingReferrals',
            'rejectedReferrals',
            'totalPointsAwarded',
            'totalPointsRedeemed',
            'topReferrers',
            'referrals',
            'suspiciousReferrals'
        ));
    }

    /**
     * Update referral reward configuration.
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'reward_points' => 'required|integer|min:1|max:100000',
            'is_enabled' => 'nullable|boolean',
        ]);

        $settings = ReferralProgramSetting::current();

        $settings->update([
            'reward_points' => $validated['reward_points'],
            'is_enabled' => $request->boolean('is_enabled'),
        ]);

        return back()->with('success', 'Referral settings updated.');
    }

    /**
     * Approve a pending referral and award points.
     */
    public function approve(Referral $referral)
    {
        DB::transaction(function () use ($referral) {

            $referral = Referral::whereKey($referral->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($referral->status !== 'pending') {
                abort(422, 'This referral has already been reviewed.');
            }

            $settings = ReferralProgramSetting::current();

            if (!$settings->is_enabled) {
                abort(422, 'The referral programme is disabled.');
            }

            $referrer = User::whereKey($referral->referrer_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($referrer->status !== 'active') {
                abort(422, 'The referrer account is not active.');
            }

            $points = $settings->reward_points;

            $referrer->increment('points_balance', $points);

            RewardTransaction::create([
                'user_id' => $referrer->id,
                'referral_id' => $referral->id,
                'type' => 'referral_bonus',
                'points' => $points,
                'description' => 'Admin-approved referral reward',
            ]);

            $referral->update([
                'status' => 'rewarded',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'rewarded_at' => now(),
            ]);
        });

        return back()->with('success', 'Referral approved and points awarded.');
    }

    /**
     * Reject a suspicious referral.
     */
    public function reject(Request $request, Referral $referral)
    {
        $validated = $request->validate([
            'admin_notes' => 'required|string|max:1000',
        ]);

        if ($referral->status !== 'pending') {
            return back()->with('error', 'Only pending referrals can be rejected.');
        }

        $referral->update([
            'status' => 'rejected',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'admin_notes' => $validated['admin_notes'],
        ]);

        return back()->with('success', 'Referral rejected.');
    }

    /**
     * Flag a referral for investigation.
     */
    public function flag(Request $request, Referral $referral)
    {
        $validated = $request->validate([
            'flag_reason' => 'required|string|max:1000',
        ]);

        $referral->update([
            'flagged_at' => now(),
            'flag_reason' => $validated['flag_reason'],
        ]);

        return back()->with('success', 'Referral flagged for investigation.');
    }

    /**
     * Credit or debit a user's points with an audit record.
     */
    public function adjustPoints(Request $request, User $user)
    {
        $validated = $request->validate([
            'action' => 'required|in:credit,debit',
            'points' => 'required|integer|min:1|max:100000',
            'description' => 'required|string|max:500',
        ]);

        DB::transaction(function () use ($validated, $user) {

            $user = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $points = (int) $validated['points'];

            if ($validated['action'] === 'debit') {
                if ($user->points_balance < $points) {
                    abort(422, 'The user does not have enough points.');
                }

                $user->decrement('points_balance', $points);
                $points = -$points;

                $type = 'admin_debit';
            } else {
                $user->increment('points_balance', $points);
                $type = 'admin_credit';
            }

            RewardTransaction::create([
                'user_id' => $user->id,
                'referral_id' => null,
                'type' => $type,
                'points' => $points,
                'description' => $validated['description']
                    . ' | Admin: ' . auth()->user()->email,
            ]);
        });

        return back()->with('success', 'User points adjusted successfully.');
    }

    /**
     * Suspend or reactivate a user's account.
     */
    public function toggleUserStatus(User $user)
    {
        if ($user->hasRole('admin')) {
            return back()->with('error', 'You cannot suspend an administrator.');
        }

        $newStatus = $user->status === 'suspended'
            ? 'active'
            : 'suspended';

        $user->update([
            'status' => $newStatus,
            'suspension_reason' => $newStatus === 'suspended'
                ? 'Suspended by administrator for referral programme abuse.'
                : null,
            'suspended_at' => $newStatus === 'suspended'
                ? now()
                : null,
            'actioned_by' => auth()->id(),
        ]);

        return back()->with(
            'success',
            "User account {$newStatus}."
        );
    }
}