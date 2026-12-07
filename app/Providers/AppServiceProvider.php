<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Listeners\AwardReferralPoints;
use Illuminate\Support\Facades\Event;
use App\Models\Category;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
       Event::listen(
            Verified::class,
            AwardReferralPoints::class
        );

        View::composer('layouts.app', function ($view) {

        $menuCategories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->with(['children' => function ($query) {
                $query->where('is_active', true)
                    ->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->get();

        $view->with('menuCategories', $menuCategories);
    });
       
    }
}
