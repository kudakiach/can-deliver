<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferralProgramSetting extends Model
{
    protected $fillable = [
        'reward_points',
        'is_enabled',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
    ];

    public static function current()
    {
        return static::firstOrCreate(
            ['id' => 1],
            [
                'reward_points' => 100,
                'is_enabled' => true,
            ]
        );
    }
}