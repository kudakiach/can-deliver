<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RewardTransaction extends Model
{
    protected $fillable = [
    'user_id',
    'referral_id',
    'type',
    'points',
    'description',
];

public function user()
{
    return $this->belongsTo(User::class);
}

public function referral()
{
    return $this->belongsTo(Referral::class);
}
}
