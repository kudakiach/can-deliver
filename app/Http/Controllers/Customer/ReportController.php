<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\Models\Report;
use Illuminate\Http\Request;

use App\Notifications\ReportSubmittedNotification;

class ReportController extends Controller
{
    private array $reasons = [
        'Fraud or scam',
        'Misleading information',
        'Duplicate listing',
        'Prohibited product',
        'Inappropriate images',
        'Fake seller',
        'Suspicious behaviour',
        'Harassment',
        'Other',
    ];

    public function reportProduct(Product $product)
    {
        return view('customer.reports.create', [
            'type' => 'product',
            'target' => $product,
            'reasons' => $this->reasons,
        ]);
    }

    public function reportSeller(User $seller)
    {
        abort_unless($seller->hasRole('seller'), 404);

        return view('customer.reports.create', [
            'type' => 'seller',
            'target' => $seller,
            'reasons' => $this->reasons,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'report_type' => ['required', 'in:product,seller'],
            'product_id' => ['nullable', 'required_if:report_type,product', 'exists:products,id'],
            'reported_user_id' => ['required', 'exists:users,id'],
            'reason' => ['required', 'in:' . implode(',', $this->reasons)],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $customer = $request->user();

        // Prevent reporting yourself
        if ((int) $customer->id === (int) $validated['reported_user_id']) {
            return back()->withErrors([
                'report' => 'You cannot report your own account.',
            ]);
        }

        // Verify that the reported seller owns the product
        if ($validated['report_type'] === 'product') {
            $product = Product::findOrFail($validated['product_id']);

            if ((int) $product->user_id !== (int) $validated['reported_user_id']) {
                abort(422, 'Invalid product owner.');
            }
        } else {
            $seller = User::findOrFail($validated['reported_user_id']);

            abort_unless($seller->hasRole('seller'), 422);
        }

        // Prevent duplicate open reports by the same customer
        $duplicate = Report::where('reporter_id', $customer->id)
            ->where('report_type', $validated['report_type'])
            ->where('reported_user_id', $validated['reported_user_id'])
            ->where('product_id', $validated['product_id'] ?? null)
            ->whereIn('status', ['pending', 'under_review'])
            ->exists();

        if ($duplicate) {
            return back()->withErrors([
                'report' => 'You already have an active report for this item.',
            ]);
        }

        $report = Report::create([
            'reporter_id' => $customer->id,
            'report_type' => $validated['report_type'],
            'product_id' => $validated['product_id'] ?? null,
            'reported_user_id' => $validated['reported_user_id'],
            'reason' => $validated['reason'],
            'description' => $validated['description'] ?? null,
            'status' => 'pending',
        ]);

        // Notify all administrators
        $admins = User::role('admin')->get();

        foreach ($admins as $admin) {
            $admin->notify(
                new ReportSubmittedNotification($report)
            );
        }

        return redirect()->back()->with(
            'success',
            'Your report has been submitted successfully.'
        );
    }

    public function myReports()
{
    $reports = Report::where('reporter_id', auth()->id())
        ->with(['product', 'reportedUser'])
        ->latest()
        ->paginate(10);

    return view('customer.reports.index', compact('reports'));
}
}
