<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSellerIsVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->hasRole('seller')) {
            abort(403);
        }

        // Check email verification
        if (!$user->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }

        // // Check admin seller verification
        // if (!$user->is_verified) {
        //     return redirect()
        //         ->route('seller.verification.pending')
        //         ->with('warning', 'Your seller account is awaiting admin approval.');
        // }

        return $next($request);
    }
}
