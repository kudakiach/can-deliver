<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\Category;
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
