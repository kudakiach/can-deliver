<?php
namespace App\Listeners;

use App\Models\Referral;
use App\Models\RewardTransaction;
use App\Models\ReferralProgramSetting;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\DB;

class AwardReferralPoints
{
    public function handle(Verified $event): void
    {
        DB::transaction(function () use ($event) {

            $referral = Referral::where(
                'referred_user_id',
                $event->user->id
            )
                ->lockForUpdate()
                ->first();

            if (!$referral || $referral->status !== 'pending') {
                return;
            }

            $settings = ReferralProgramSetting::current();

            if (!$settings->is_enabled) {
                return;
            }

            $referrer = $referral->referrer()
                ->lockForUpdate()
                ->first();

            if (!$referrer || $referrer->status !== 'active') {
                return;
            }

            $points = $settings->reward_points;

            $referrer->increment('points_balance', $points);

            RewardTransaction::create([
                'user_id' => $referrer->id,
                'referral_id' => $referral->id,
                'type' => 'referral_bonus',
                'points' => $points,
                'description' => 'Successful referral reward',
            ]);

            $referral->update([
                'status' => 'rewarded',
                'rewarded_at' => now(),
            ]);
        });
    }
}