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
        ]);

        $customerRole = Role::where('name', 'customer')
            ->where('guard_name', 'web')
            ->first();

        if (!$customerRole) {
            return back()
                ->withInput($request->only('name', 'email', 'phone_number'))
                ->withErrors([
                    'email' => 'Customer registration is currently unavailable. Please contact the administrator.',
                ]);
        }

        $user = DB::transaction(function () use ($validated, $customerRole) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone_number' => $validated['phone_number'],
                'password' => Hash::make($validated['password']),
                'status' => 'active',
            ]);

            $user->assignRole($customerRole);

            return $user;
        });

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->intended(route('customer.products.index'))
            ->with('success', 'Your account has been created successfully. Welcome!');
    }
}
