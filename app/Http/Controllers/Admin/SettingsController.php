<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    /**
     * Display the settings page.
     */
    public function index()
    {
        return view('admin.settings');
    }


    /**
     * Update administrator profile.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate(['name' => ['required', 'string', 'max:255',], 'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id),], 'address' => ['nullable', 'string', 'max:1000',], 'phone' => ['nullable', 'string', 'max:30',], 'whatsapp' => ['nullable', 'string', 'max:30',],]);
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->address = $validated['address'] ?? null;
        $user->phone = $validated['phone'] ?? null;
        $user->whatsapp = $validated['whatsapp'] ?? null;
        $user->save();
        return back()->with('success', 'Administrator profile updated successfully.');
    }
    public function updateProfilePhoto(Request $request)
    {
        $request->validate([
            'profile_photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $user = Auth::user();

        // Delete old profile photo
        if ($user->profile_photo && \Storage::disk('public')->exists($user->profile_photo)) {
            \Storage::disk('public')->delete($user->profile_photo);
        }

        // Store new photo
        $path = $request->file('profile_photo')->store('profile-photos', 'public');

        $user->profile_photo = $path;
        $user->save();

        return back()->with(
            'success',
            'Profile photo updated successfully.'
        );
    }

    /**
     * Update administrator password.
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        $user = Auth::user();

        $user->password = Hash::make(
            $validated['password']
        );

        $user->save();

        return back()->with(
            'success',
            'Password updated successfully.'
        );
    }


    /**
     * Update platform preferences.
     */
    public function updatePreferences(Request $request)
    {
        $validated = $request->validate([
            'platform_name' => [
                'required',
                'string',
                'max:255',
            ],

            'platform_email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'registration' => [
                'nullable',
                'boolean',
            ],

            'maintenance' => [
                'nullable',
                'boolean',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Save platform settings
        |--------------------------------------------------------------------------
        |
        | This section can be connected to a settings table.
        | For now, the validated settings are stored in the session.
        |
        */

        session([
            'platform_name' => $validated['platform_name'],

            'platform_email' => $validated['platform_email'] ?? null,

            'registration' => $request->boolean('registration'),

            'maintenance' => $request->boolean('maintenance'),
        ]);

        return back()->with(
            'success',
            'Platform preferences updated successfully.'
        );
    }


    /**
     * Clear application cache.
     */
    public function clearCache()
    {
        Artisan::call('optimize:clear');

        return back()->with(
            'success',
            'Application cache cleared successfully.'
        );
    }
}
