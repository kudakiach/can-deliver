<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show(Request $request, Category $category)
    {
        // Include the selected category and its direct subcategories.
        $categoryIds = collect([$category->id])
            ->merge($category->children()->pluck('id'))
            ->unique()
            ->values();

        // Retrieve published products belonging to this category.
        $products = Product::with(['images', 'category'])
            ->whereIn('category_id', $categoryIds)
            ->where('status', 'published')
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>=', now());
            })
            ->latest('published_at')
            ->paginate(20)
            ->withQueryString();

        // Get subcategories for navigation.
        $subcategories = $category->children()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('customer.categories.show', compact(
            'category',
            'products',
            'subcategories'
        ));
    }
}
