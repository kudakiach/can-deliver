<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),

            'sellers' => User::role('seller')->count(),

            'products' => Product::count(),

            'pending' => Product::where('status', 'pending')->count(),

            'published' => Product::where('status', 'published')->count(),

            'rejected' => Product::where('status', 'rejected')->count(),

            'suspended' => Product::where('status', 'suspended')->count(),

            // Replace these placeholders when the modules are implemented.
            'active_ads' => 0,
        ];

        $recentProducts = Product::with('user')
            ->latest()
            ->take(5)
            ->get();

        $recentUsers = User::with('roles')
            ->latest()
            ->take(5)
            ->get();

        $activityLabels = [];
        $productActivity = [];
        $userActivity = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);

            $activityLabels[] = $date->format('M Y');

            $productActivity[] = Product::whereYear(
                'created_at', $date->year
            )->whereMonth(
                'created_at', $date->month
            )->count();

            $userActivity[] = User::whereYear(
                'created_at', $date->year
            )->whereMonth(
                'created_at', $date->month
            )->count();
        }

        return view('admin.dashboard', compact(
            'stats',
            'recentProducts',
            'recentUsers',
            'activityLabels',
            'productActivity',
            'userActivity'
        ));
    }
}
