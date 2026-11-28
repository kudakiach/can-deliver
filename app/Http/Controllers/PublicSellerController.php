<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;

class PublicSellerController extends Controller
{
    public function show(User $seller)
    {
        // Only display seller accounts
        abort_unless($seller->hasRole('seller'), 404);

        $seller->load('sellerProfile');

        // A seller profile must exist
        abort_unless($seller->sellerProfile, 404);

        // Retrieve publicly available products
        $products = Product::with([
                'category',
                'primaryImage',
            ])
            ->where('user_id', $seller->id)
            ->where('status', 'published')
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->latest('published_at')
            ->paginate(12);

        $totalListings = Product::where('user_id', $seller->id)
            ->where('status', 'published')
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->count();

        return view('customer.sellers.profile', compact(
            'seller',
            'products',
            'totalListings'
        ));
    }
}
