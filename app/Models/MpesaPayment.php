<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MpesaPayment extends Model
{
    protected $fillable = [
        'user_id',
        'ad_promotion_id',
        'phone_number',
        'amount',
        'merchant_request_id',
        'checkout_request_id',
        'mpesa_receipt_number',
        'status',
        'result_description',
        'callback_response',
        'paid_at',
    ];

    protected $casts = [
        'callback_response' => 'array',
        'paid_at' => 'datetime',
    ];

    public function promotion()
    {
        return $this->belongsTo(AdPromotion::class, 'ad_promotion_id');
    }
}