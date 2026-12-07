<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Spatie\Permission\Models\Role;
use App\Models\Referral;
use Illuminate\Auth\Events\Registered;

class RegisterController extends Controller
{
    /**
     * Display registration form.
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Register a new customer.
     */
    
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],

        'email' => [
            'required',
            'string',
            'email',
            'max:255',
            'unique:users,email',
        ],

        'phone_number' => [
            'required',
            'string',
            'max:20',
            'unique:users,phone_number',
            'regex:/^\+?[0-9\s\-()]{9,20}$/',
        ],

        'password' => [
            'required',
            'confirmed',
            PasswordRule::min(8),
        ],

        'referral_code' => [
            'nullable',
            'string',
            'max:20',
        ],
    ]);

    $customerRole = Role::where('name', 'customer')
        ->where('guard_name', 'web')
        ->first();

    if (!$customerRole) {
        return back()
            ->withInput($request->only(
                'name',
                'email',
                'phone_number',
                'referral_code'
            ))
            ->withErrors([
                'email' => 'Customer registration is currently unavailable. Please contact the administrator.',
            ]);
    }

    try {

        $user = DB::transaction(function () use ($validated, $customerRole) {

            // Create customer
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone_number' => $validated['phone_number'],
                'password' => Hash::make($validated['password']),
                'status' => 'active',
            ]);

            // Assign customer role
            $user->assignRole($customerRole);

            // Process referral code
            $referralCode = strtoupper(trim(
                $validated['referral_code'] ?? ''
            ));

            if ($referralCode !== '') {

                // Find the user who owns this referral code
                $referrer = User::whereRaw(
                    'UPPER(referral_code) = ?',
                    [$referralCode]
                )->first();

                if (!$referrer) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'referral_code' => 'The referral code provided is invalid.',
                    ]);
                }

                // Prevent self-referrals
                if ($referrer->id === $user->id) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'referral_code' => 'You cannot use your own referral code.',
                    ]);
                }

                // Create referral record
                Referral::create([
                    'referrer_id' => $referrer->id,
                    'referred_user_id' => $user->id,
                    'referral_code' => $referrer->referral_code,
                    'status' => 'pending',
                ]);
            }

            return $user;
        });

        // Send registration event after successful database transaction
        event(new Registered($user));

        return redirect()
            ->route('login')
            ->with('success', 'Registration successful. Please verify your email.');

    } catch (\Illuminate\Validation\ValidationException $e) {

        throw $e;

    } catch (\Throwable $e) {

        \Illuminate\Support\Facades\Log::error(
            'Customer registration failed',
            ['error' => $e->getMessage()]
        );

        return back()
            ->withInput($request->only(
                'name',
                'email',
                'phone_number',
                'referral_code'
            ))
            ->withErrors([
                'email' => 'Registration could not be completed. Please try again.',
            ]);
    }
}

}
