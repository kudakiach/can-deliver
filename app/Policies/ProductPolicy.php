<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProductPolicy
{

  
    public function before(User $user, string $ability): ?bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return null;
    }
    /**
     * Determine whether the user can view any Product.
     */
    public function viewAny(User $user): bool
    {
            
        return $user->hasRole('admin');
    }

    

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('admin') | $user->hasRole('seller');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Product $product): bool
    {
        return $user->hasRole('admin')
            || (
                $user->can('products.update_own')
                && $product->user_id === $user->id
            );
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Product $product): bool
    {
        return $user->hasRole('admin')
            || (
                $user->can('products.delete_own')
                && $product->user_id === $user->id
            );
    }

    public function approve(User $user): bool
    {
        return $user->can('products.approve');
    }

    public function reject(User $user): bool
    {
        return $user->can('products.reject');
    }
}
