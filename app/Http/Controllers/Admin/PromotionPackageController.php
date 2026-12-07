<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromotionPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PromotionPackageController extends Controller
{
    public function index()
    {
        $packages = PromotionPackage::orderBy('sort_order')->get();

        return view('admin.referrals.packages', compact('packages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:1000',
            'points_cost' => 'required|integer|min:1',
            'duration_days' => 'required|integer|min:1',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        PromotionPackage::create([
            ...$validated,
            'slug' => Str::slug($validated['name']) . '-' . Str::lower(Str::random(5)),
            'is_active' => true,
        ]);

        return back()->with('success', 'Promotion package created.');
    }

    public function update(Request $request, PromotionPackage $package)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:1000',
            'points_cost' => 'required|integer|min:1',
            'duration_days' => 'required|integer|min:1',
            'price_kes' => 'required|integer|min:1',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $package->update([
            ...$validated,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Promotion package updated.');
    }

    public function destroy(PromotionPackage $package)
    {
        // Disable packages instead of deleting them so historical
        // promotion records and references are not disrupted.
        $package->update(['is_active' => false]);

        return back()->with('success', 'Promotion package disabled.');
    }
}