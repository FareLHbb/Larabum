<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // Profil sendiri (user login)
    public function myProfile()
    {
        $user = Auth::user();

        // Ambil post user login
        $posts = Post::where('user_id', $user->id)->latest()->get();

        // ❌ TIDAK perlu kirim $user, pakai Auth::user() di blade
        return view('profil', compact('posts'));
    }

    // Profil user lain
    public function show(User $user)
    {
        $posts = Post::where('user_id', $user->id)->latest()->get();

        return view('profil', compact('user', 'posts'));
    }

    // Update profil sendiri
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'   => 'required|string|max:255',
            'avatar' => 'nullable|image|max:2048',
        ]);

        $user->name = $request->name;

        // Update avatar jika ada file
        if ($request->hasFile('avatar')) {

            // Hapus avatar lama
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Simpan avatar baru
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
        }

        $user->save();

        // 🔥 WAJIB: refresh session user supaya avatar langsung berubah
        Auth::setUser($user);

        return redirect()->route('profile')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}
