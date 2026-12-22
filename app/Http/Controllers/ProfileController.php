<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        return view('admin.profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'phone' => 'nullable|string|max:20',
            'dokan_store_name' => 'nullable|string|max:255',
            'dokan_custom_business_name' => 'nullable|string|max:255',
            'store_description' => 'nullable|string',
            'address_1' => 'nullable|string|max:255',
            'address_2' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'zip_code' => 'nullable|string|max:50',
            'country_code' => 'nullable|string|max:10',
            'avatar' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp,avif,bmp|max:51200',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = $path;
        }

        $validated['name'] = $validated['first_name'] . ' ' . $validated['last_name'];
        unset($validated['first_name'], $validated['last_name']);

        $settings = is_array($user->dokan_profile_settings) ? $user->dokan_profile_settings : [];
        $settings['store_description'] = $validated['store_description'] ?? null;
        $settings['address'] = [
            'street_1' => $validated['address_1'] ?? null,
            'street_2' => $validated['address_2'] ?? null,
            'city' => $validated['city'] ?? null,
            'state' => $validated['state'] ?? null,
            'zip' => $validated['zip_code'] ?? null,
            'country' => $validated['country_code'] ?? null,
        ];
        
        $validated['dokan_profile_settings'] = $settings;

        unset($validated['store_description'], $validated['address_1'], $validated['address_2'], $validated['city'], $validated['state'], $validated['zip_code'], $validated['country_code']);

        $user->update($validated);

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully.');
    }

    public function destroy(Request $request)
    {
        $user = auth()->user();

        if ($user) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $user->delete();

            return redirect()->route('login')->with('success', 'Your account has been deleted successfully.');
        }

        return redirect()->route('login');
    }
}
