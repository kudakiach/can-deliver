<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class CustomerProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::published()
            ->with([
                'category',
                'primaryImage',
                'user.sellerProfile',
            ]);

        // Search products
        if ($request->filled('search')) {
            $search = $request->search;

            $products->where(function ($query) use ($search) {
                $query->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $products->where('category_id', $request->category);
        }

        // Filter by county
        if ($request->filled('county')) {
            $products->where('county', $request->county);
        }

        // Filter by price range
        if ($request->filled('min_price')) {
            $products->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $products->where('price', '<=', $request->max_price);
        }

        // Filter by product condition
        if ($request->filled('condition')) {
            $products->where('condition', $request->condition);
        }

        // Sort products
        switch ($request->get('sort', 'latest')) {
            case 'price_low':
                $products->orderBy('price', 'asc');
                break;

            case 'price_high':
                $products->orderBy('price', 'desc');
                break;

            case 'popular':
                $products->orderBy('views_count', 'desc');
                break;

            default:
                $products->latest();
                break;
        }

        $products = $products->paginate(12)->withQueryString();

        $categories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $counties = Product::published()
            ->whereNotNull('county')
            ->distinct()
            ->orderBy('county')
            ->pluck('county');

        return view('customer.products.index', compact(
            'products',
            'categories',
            'counties'
        ));
    }

    

    public function show(Product $product)
    {
        abort_unless(
            $product->status === 'published' &&
            (!$product->expires_at || $product->expires_at->isFuture()),
            404
        );

        $product->load([
            'category',
            'images',
            'primaryImage',
            'attributeValues.categoryAttribute',
            'user.sellerProfile',
        ]);

        $product->incrementViews();

        return view('customer.products.show', compact('product'));
    }
}