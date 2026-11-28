<?php

namespace App\Http\Controllers\Seller;
use App\Models\Product;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class SellerController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Retrieve only products belonging to this seller.
        $products = Product::where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        return view('seller.dashboard', compact('products'));
    }

    
}
