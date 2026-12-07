<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([ 
     'name',
    'email',
    'phone_number',
    'password',
    'status',
    'suspension_reason',
    'suspended_at',
    'rejection_reason',
    'rejected_at',
    'actioned_by',
    ])
]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
             'email_verified_at' => 'datetime',
        'suspended_at' => 'datetime',
        'rejected_at' => 'datetime',
        'password' => 'hashed',
        ];
    }

    public function actionedBy()
{
    return $this->belongsTo(User::class, 'actioned_by');
}

    // inverse relationship on the User model
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function sellerProfile()
    {
        return $this->hasOne(SellerProfile::class, 'user_id');
    }

    protected static function booted(): void
    {
        static::creating(function ($user) {
            if (!$user->referral_code) {
                do {
                    $code = strtoupper(\Illuminate\Support\Str::random(8));
                } while (
                    static::where('referral_code', $code)->exists()
                );

                $user->referral_code = $code;
            }
        });
    }

    public function referrals()
    {
        return $this->hasMany(Referral::class, 'referrer_id');
    }

    public function referredBy()
    {
        return $this->hasOne(Referral::class, 'referred_user_id');
    }

    public function rewardTransactions()
    {
        return $this->hasMany(RewardTransaction::class);
    }

    public function adPromotions()
    {
        return $this->hasMany(AdPromotion::class);
    }

    public function referralsMade()
{
    return $this->hasMany(
        Referral::class,
        'referrer_id'
    );
}

public function referralReceived()
{
    return $this->hasOne(
        Referral::class,
        'referred_user_id'
    );
}



}
