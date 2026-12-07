<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionPackage extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'points_cost',
        'duration_days',
        'price_kes',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}