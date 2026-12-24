<?php

namespace App\Http\Controllers\Siswa\Profil;

use App\Http\Controllers\Siswa\SiswaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfilController extends SiswaController
{
    public function index(Request $request)
    {
        $siswa = $this->siswa($request);
        $user = $request->user();

        return view('siswa.profil.index', compact('siswa', 'user'));
    }

    public function update(Request $request)
    {
        $siswa = $this->siswa($request);
        $user = $request->user();
        $data =         $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'kota' => ['nullable', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $siswa->update([
            'nama' => $data['nama'],
            'email' => $data['email'] ?? $siswa->email,
            'no_hp' => $data['no_hp'] ?? $siswa->no_hp,
            'kota' => $data['kota'] ?? $siswa->kota,
        ]);

        if (array_key_exists('email', $data) && $data['email']) {
            $user->email = $data['email'];
        }
        if (!empty($data['password'])) {
            $user->password_hash = Hash::make($data['password']);
        }
        if ($request->hasFile('avatar')) {
            $oldAvatar = $user->avatar_url;
            $user->avatar_url = $request->file('avatar')->store('profile', 'public');
            if ($oldAvatar) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($oldAvatar);
            }
        }
        $user->save();

        return redirect()->route('siswa.profil')->with('success', 'Profil siswa berhasil diperbarui.');
    }
}
