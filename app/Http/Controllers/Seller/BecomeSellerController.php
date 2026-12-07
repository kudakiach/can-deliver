<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\SellerProfile;
use Illuminate\Support\Facades\Log;
use Throwable;

class BecomeSellerController extends Controller
{
    public function create()
    {
        $user = Auth::user();

        // A user should only create one seller profile.
        if ($user->sellerProfile()->exists()) {
            return redirect()->route('seller.dashboard')
                ->with('info', 'You already have a seller profile.');
        }

        return view('seller.become-seller');
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->sellerProfile()->exists()) {
            return redirect()->route('seller.dashboard')
                ->with('info', 'You already have a seller profile.');
        }

        $validated = $request->validate([
            'seller_type' => [
                'required',
                Rule::in(['individual', 'business']),
            ],

            'display_name' => [
                'required',
                'string',
                'max:150',
            ],

            'profile_photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'business_name' => [
                'nullable',
                'required_if:seller_type,business',
                'string',
                'max:150',
            ],

            'bio' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'public_phone' => [
                'required',
                'string',
                'max:20',
            ],

            'whatsapp_number' => [
                'nullable',
                'string',
                'max:20',
            ],

           

            'preferred_contact_methods' => [
                'required',
                'array',
                'min:1',
            ],
            'county_id' => [
                'required',
                'exists:counties,id',
            ],

            'sub_county_id' => [
                'required',
                Rule::exists('sub_counties', 'id')
                    ->where('county_id', $request->county_id),
            ],

            'ward_id' => [
                'required',
                Rule::exists('wards', 'id')
                    ->where('sub_county_id', $request->sub_county_id),
            ],

            'area_id' => [
                'nullable',
                Rule::exists('areas', 'id')
                    ->where('ward_id', $request->ward_id),
            ],

            'preferred_contact_methods.*' => [
                Rule::in(['phone', 'whatsapp', 'message']),
            ],
        ]);

        // A business name is not needed for individual sellers.
        if ($validated['seller_type'] === 'individual') {
            $validated['business_name'] = null;
        }

        $photoPath = null;

        try {
            if ($request->hasFile('profile_photo')) {
                $photoPath = $request->file('profile_photo')
                    ->store('seller-profiles', 'public');
            }

            DB::transaction(function () use (
                $validated,
                $user,
                $photoPath
            ) {
                SellerProfile::create([
                    'user_id' => $user->id,
                    'seller_type' => $validated['seller_type'],
                    'display_name' => $validated['display_name'],
                    'profile_photo' => $photoPath,
                    'business_name' => $validated['business_name'] ?? null,
                    'bio' => $validated['bio'] ?? null,
                    'public_phone' => $validated['public_phone'],
                    'whatsapp_number' => $validated['whatsapp_number'] ?? null,
                    

                     'county_id' => $validated['county_id'],
                    'sub_county_id' => $validated['sub_county_id'],
                    'ward_id' => $validated['ward_id'],
                    'area_id' => $validated['area_id'] ?? null,

                    'preferred_contact_methods' => $validated['preferred_contact_methods'],
                ]);

                // Add the seller role without removing the customer role.
                $user->assignRole('seller');
            });

            return redirect()->route('seller.dashboard')
                ->with('success', 'Your seller account has been created successfully.');
        } catch (\Throwable $e) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }
             Log::error('Seller Registration failed', [
                'user_id' => auth()->id(),
               
                'error' => $e->getMessage(),
            ]);
            report($e);

            return back()
                ->withInput()
                ->with('error', 'We could not create your seller profile. Please try again.');
        }
    }
}