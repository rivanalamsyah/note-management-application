<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    // ✅ Ini method yang semula tidak ada
    public function edit(): View
    {
        return view('profile.show');
    }

    // Opsional: Jika ingin profile bisa diakses dengan /profile/show
    public function show(): View
    {
        return view('profile.show');
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . auth()->id()],
            'timezone' => ['required', 'string', 'timezone'],
        ]);

        auth()->user()->update($validated);

        return redirect()->route('profile.edit')
            ->with('success', __('Profile updated successfully'));
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        auth()->user()->update([
            'password' => bcrypt($validated['password'])
        ]);

        return redirect()->route('profile.edit')
            ->with('success', __('Password updated successfully'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        auth()->logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', __('Account deleted successfully'));
    }
}
