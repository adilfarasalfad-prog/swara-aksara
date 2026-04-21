<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ViewsController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Auto-detect if mobile device and render appropriate view
        $isMobile = $request->attributes->get('isMobile', false);
        $viewName = $isMobile ? 'profil-mobile' : 'profil';

        return view($viewName, ['user' => $user]);
    }

    public function edit(Request $request)
    {
        $user = Auth::user();

        // Auto-detect if mobile device and render appropriate view
        $isMobile = $request->attributes->get('isMobile', false);
        $viewName = $isMobile ? 'edit-profil-mobile' : 'edit-profil';

        return view($viewName, ['user' => $user]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        // Validate input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|max:255|unique:users,username,' . $user->id,
            'jenis_kelamin' => 'nullable|string|in:Laki-laki,Perempuan',
            'pekerjaan' => 'nullable|string|max:255',
            'domisili' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:6',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Update user
        $user->name = $validated['name'];
        if (!empty($validated['username'])) {
            $user->username = $validated['username'];
        }
        if (!empty($validated['jenis_kelamin'])) {
            $user->jenis_kelamin = $validated['jenis_kelamin'];
        }
        if (!empty($validated['pekerjaan'])) {
            $user->pekerjaan = $validated['pekerjaan'];
        }
        if (!empty($validated['domisili'])) {
            $user->domisili = $validated['domisili'];
        }
        if (!empty($validated['password'])) {
            $user->password = bcrypt($validated['password']);
        }

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            // Delete old photo if exists
            if ($user->profile_photo) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->profile_photo);
            }

            // Store new photo
            $photoPath = $request->file('profile_photo')->store('profiles', 'public');
            $user->profile_photo = $photoPath;
        }

        $user->save();

        return redirect()->route('profil.edit')->with('success', 'Informasi akun berhasil diperbarui.');
    }

    /**
     * Toggle dark mode for the current user
     */
    public function toggleDarkMode(Request $request)
    {
        $user = Auth::user();
        $user->dark_mode = !$user->dark_mode;
        $user->save();

        return response()->json([
            'success' => true,
            'dark_mode' => $user->dark_mode,
            'message' => $user->dark_mode ? 'Dark mode diaktifkan' : 'Dark mode dinonaktifkan'
        ]);
    }
}
