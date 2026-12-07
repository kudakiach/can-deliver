<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Display the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }


    /**
     * Authenticate the user.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (!Auth::attempt($credentials, $remember)) {
            throw ValidationException::withMessages([
                'email' => 'The provided email or password is incorrect.',
            ]);
        }

        // Regenerate session ID after successful login.
        $request->session()->regenerate();

        if (!Auth::user()->hasVerifiedEmail()) {

            Auth::logout();
                return back()->withErrors([
                'email' => 'Email Verification pending, Verify Email First.'
            ]);
        }

        // if(Auth::user()->email_verified_at === null ) {
        //     Auth::logout();
             
        //     return back()->withErrors([
        //         'email' => 'You are required to verify the email.'
        //     ]);
        // }

        if (Auth::user()->hasRole('admin')) {
                Auth::logout();

                return back()->withErrors([
                    'email' => 'You are not authorized to access this panel.',
                ]);
        }

         if (
        Auth::user()->hasRole('seller') &&
         Auth::user()->status === 'rejected'
    ) {

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return back()->withErrors([
            'email' => 'Your seller account has been rejected. Please contact support.',
        ]);
    }

            if(Auth::user()->hasRole("seller")){
                return redirect()->route('seller.dashboard');
            }

        // Redirect to the originally requested page, or homepage.
        return redirect()->intended('/');
    }

   

    /**
     * Log the user out.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'You have been logged out successfully.');
    }
}
