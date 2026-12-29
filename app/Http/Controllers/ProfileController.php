<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function showAdmin(Request $request)
    {
        return view('admin.profile.index', ['user' => $request->user()]);
    }

    public function updateAdmin(Request $request)
    {
        $this->saveProfile($request);

        return redirect()->route('admin.profile')->with('success', 'Profil berhasil diperbarui.');
    }

    public function showKaprog(Request $request)
    {
        return view('kaprog.profile.index', ['user' => $request->user()]);
    }

    public function updateKaprog(Request $request)
    {
        $this->saveProfile($request);

        return redirect()->route('kaprog.profile')->with('success', 'Profil berhasil diperbarui.');
    }

    public function showPembimbing(Request $request)
    {
        return view('pembimbing.profile.index', ['user' => $request->user()]);
    }

    public function updatePembimbing(Request $request)
    {
        $this->saveProfile($request);

        return redirect()->route('pembimbing.profile')->with('success', 'Profil berhasil diperbarui.');
    }

    public function showWaliKelas(Request $request)
    {
        return view('wali-kelas.profile.index', ['user' => $request->user()]);
    }

    public function updateWaliKelas(Request $request)
    {
        $this->saveProfile($request);

        return redirect()->route('wali-kelas.profile')->with('success', 'Profil berhasil diperbarui.');
    }

    public function showHubin(Request $request)
    {
        return view('hubin.profile.index', ['user' => $request->user()]);
    }

    public function updateHubin(Request $request)
    {
        $this->saveProfile($request);

        return redirect()->route('hubin.profile')->with('success', 'Profil berhasil diperbarui.');
    }

    private function saveProfile(Request $request): void
    {
        $user = $request->user();
        $data = $request->validate([
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        if (!empty($data['password'])) {
            $user->password_hash = Hash::make($data['password']);
        }

        if ($request->hasFile('avatar')) {
            $oldAvatar = $user->avatar_url;
            $user->avatar_url = $request->file('avatar')->store('profile', 'public');
            if ($oldAvatar) {
                Storage::disk('public')->delete($oldAvatar);
            }
        }

        $user->save();
    }
}
