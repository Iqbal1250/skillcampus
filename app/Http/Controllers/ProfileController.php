<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog;
use App\Models\User;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'full_name'     => 'required|string|max:255',
            'email'         => 'required|email|max:255|unique:users,email,' . auth()->id(),
            'password'      => 'nullable|min:8|confirmed',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = auth()->user();

        // Update data dasar
        $user->full_name = $request->full_name;
        $user->email     = $request->email;

        // Update password jika diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // Upload foto profil
        if ($request->hasFile('profile_image')) {

            // Hapus foto lama
            if ($user->profile_image && Storage::disk('public')->exists($user->profile_image)) {
                Storage::disk('public')->delete($user->profile_image);
            }

            $path = $request->file('profile_image')
                            ->store('profile-images', 'public');

            $user->profile_image = $path;
        }

        $user->save();

        return redirect()
            ->route('profile.show')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function activity()
    {
        $userId = Auth::id();

        // Ambil aktivitas log user, terbaru ke atas, paginasi 10
        $activities = ActivityLog::where('user_id', $userId)
            ->orderBy('timestamp', 'desc')
            ->paginate(10);

        return view('profile.activity', compact('activities'));
    }
   
}
