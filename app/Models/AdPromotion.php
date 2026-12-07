<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdPromotion extends Model
{
    //
    protected $fillable = [
        'user_id',
        'product_id',
        'points_used',
        'status',
        'starts_at',
        'ends_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
    public function package()
    {
        return $this->belongsTo(
            PromotionPackage::class,
            'promotion_package_id'
        );
    }

    public function mpesaPayment()
    {
        return $this->hasOne(MpesaPayment::class, 'ad_promotion_id');
    }
}
