<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminProductController extends Controller
{
    /**
     * Display marketplace product listings.
     */
    public function index(Request $request)
    {
        $query = Product::with([
            'category',
            'user.sellerProfile',
            'primaryImage',
        ]);

        // Filter by product status
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Search products and sellers
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $products = $query->latest()->paginate(12)->withQueryString();

        // Listing statistics
        $stats = [
            'all' => Product::count(),
            'pending' => Product::where('status', 'pending')->count(),
            'published' => Product::where('status', 'published')->count(),
            'rejected' => Product::where('status', 'rejected')->count(),
        ];

        return view('admin.products.index', compact('products', 'stats'));
    }

    /**
     * Display a single product for review.
     */
    public function show(Product $product)
    {
        $product->load([
            'category',
            'user.sellerProfile',
            'images',
            'primaryImage',
            'attributeValues.categoryAttribute',
        ]);

        return view('admin.products.show', compact('product'));
    }

    /**
     * Approve a pending product.
     */
    public function approve(Product $product)
    {
        if ($product->status !== 'pending') {
            return back()->with('error', 'Only pending products can be approved.');
        }

        $product->update([
            'status' => 'published',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
            'published_at' => now(),
            'rejection_reason' => null,
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product approved and published successfully.');
    }

    /**
     * Reject a pending product.
     */
    public function reject(Request $request, Product $product)
    {
        if ($product->status !== 'pending') {
            return back()->with('error', 'Only pending products can be rejected.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ]);

        $product->update([
            'status' => 'rejected',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product rejected successfully.');
    }
}