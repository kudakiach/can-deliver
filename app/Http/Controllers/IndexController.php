<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class IndexController extends Controller
{
    public function index()
    {
        // Base query: only publicly available products.
        $publishedProducts = Product::query()
            ->where('status', 'published')
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>=', now());
            });

        // Promoted products:
        // Connect this collection to your existing active advertisement
        // and promotion records, including payment/points eligibility.
        
        $promotedProducts =  Product::query()
            ->published()
            ->whereHas('promotions', function ($query) {
                $query->where('status', 'active')
                    ->where('starts_at', '<=', now())
                    ->where('ends_at', '>', now());
            })
            ->with([
                'images',
                'primaryImage',
                'category',
                'user',
                'promotions' => function ($query) {
                    $query->where('status', 'active')
                        ->where('starts_at', '<=', now())
                        ->where('ends_at', '>', now())
                        ->with('package');
                },
            ])
            ->latest('published_at')
            ->get();
        
      
        // Featured products:
        // Temporarily use popular listings until you add an
        // admin-managed featured flag or featured-products relation.
            $featuredProducts = Product::query()
            ->published()
            ->whereDoesntHave('promotions')
            ->with(['images', 'primaryImage', 'category', 'user'])
            ->latest('published_at') 
            ->limit(8)
            ->get();

      

        // Recently published products.
        $newProducts = (clone $publishedProducts)
            ->with(['images', 'category'])
            ->latest('published_at')
            ->take(8)
            ->get();

          
        // Main active categories.
        $categories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->take(12)
            ->get();
      

        // Approved sellers with seller profiles.
        $sellers = User::role('seller')
            
            ->whereHas('sellerProfile')
            ->with('sellerProfile')
            ->latest()
            ->take(4)
            ->get();

        return view('home', compact(
            'promotedProducts',
            'featuredProducts',
            'newProducts',
            'categories',
            'sellers'
        ));
    }
}
