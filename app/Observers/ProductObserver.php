<?php

namespace App\Observers;

use App\Models\Product;
use App\Models\User;
use App\Notifications\NewProductPublishedNotification;
use Illuminate\Support\Facades\Notification;

class ProductObserver
{
    public function updated(Product $product): void
    {
        // Notify administrators only when status changes to published.
        if (
            !$product->wasChanged('status') ||
            $product->status !== 'published'
        ) {
            return;
        }

        $notifyAdmins = function () use ($product) {

            $admins = User::role('admin')
                ->where('status', 'active')
                ->get();

            if ($admins->isNotEmpty()) {
                Notification::send(
                    $admins,
                    new NewProductPublishedNotification($product)
                );
            }
        };

        // Wait until the surrounding database transaction commits.
        if (function_exists('dispatch')) {
            \Illuminate\Support\Facades\DB::afterCommit($notifyAdmins);
        }
    }
}