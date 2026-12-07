<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductPageController extends Controller
{
    /**
     * Display marketplace products.
     */
    public function index()
    {
        return view('products.index');
    }

    public function showContact(Product $product)
    {
        abort_unless($product->status === 'published', 404);

        return redirect()
            ->route('products.show', $product->slug)
            ->with('show_seller_contacts', true);
    }

    /**
     * Display the product creation form.
     */
     #[Middleware('permission:products.create')]
    public function create()
    {
        $categories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->with(['children' => function ($query) {
                $query->where('is_active', true)
                    ->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->get();

        return view('seller.product.create', compact('categories'));
    }
}
