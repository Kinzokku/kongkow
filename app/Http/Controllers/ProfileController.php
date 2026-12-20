<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
            // kalau mau ganti password, wajib isi password lama
            'current_password' => 'required_with:password|nullable|current_password',
            'avatar' => 'nullable|image|max:2048',
        ]);

        unset($data['current_password']);

        if ($request->hasFile('avatar')) {
            if (auth()->user()->avatar) {
                Storage::disk('public')->delete(auth()->user()->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }
        if (empty($data['password'])) {
            unset($data['password']);
        }

        auth()->user()->update($data);

        return back()->with('success', __('Profile updated.'));
    }
}
