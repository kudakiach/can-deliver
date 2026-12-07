<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;


class SellerProfile extends Model
{
    protected $fillable = [
        'user_id',
        'seller_type',
        'display_name',
        'profile_photo',
        'business_name',
        'bio',
        'public_phone',
        'whatsapp_number',
        

        'county_id',
        'sub_county_id',
        'ward_id',
        'area_id',

        'preferred_contact_methods',
    ];

    protected function casts(): array
    {
        return [
            'preferred_contact_methods' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function county()
    {
        return $this->belongsTo(County::class);
    }

    public function subCounty()
    {
        return $this->belongsTo(SubCounty::class);
    }

    public function ward()
    {
        return $this->belongsTo(Ward::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

}