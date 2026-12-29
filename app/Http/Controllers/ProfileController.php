<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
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
        $this->saveProfile($request, false);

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

    private function saveProfile(Request $request, bool $allowSignature = true): void
    {
        $user = $request->user();
        $data = $request->validate([
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'signature_data' => ['nullable', 'string', 'max:3000000'],
            'remove_signature' => ['nullable', 'boolean'],
        ], [
            'signature_data.max' => 'Ukuran gambar E-Sign terlalu besar. Gunakan foto yang lebih ringkas atau geser slider sensitivitas.',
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

        $guru = $user->guru;
        if ($guru && $allowSignature) {
            if (!empty($data['remove_signature']) && $guru->ttd_elektronik_url) {
                Storage::disk('public')->delete($guru->ttd_elektronik_url);
                $guru->ttd_elektronik_url = null;
                $guru->save();
            }

            if (!empty($data['signature_data']) && preg_match('/^data:image\/png;base64,(.+)$/', $data['signature_data'], $matches)) {
                $binary = base64_decode($matches[1], true);
                if ($binary !== false && strlen($binary) > 0 && str_starts_with($binary, "\x89PNG\r\n\x1a\n")) {
                    $oldSignature = $guru->ttd_elektronik_url;
                    $filename = 'signatures/guru-' . $guru->id . '-' . Str::random(12) . '.png';
                    Storage::disk('public')->put($filename, $binary);
                    $guru->ttd_elektronik_url = $filename;
                    $guru->save();

                    if ($oldSignature && $oldSignature !== $filename) {
                        Storage::disk('public')->delete($oldSignature);
                    }
                }
            }
        }
    }
}
