<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'string', 'max:150'],
            'password' => ['required', 'string'],
        ]);

        $userId = trim($data['user_id']);
        $account = User::where('username', $userId)
            ->orWhere('email', $userId)
            ->first();

        if (!$account) {
            $account = Guru::where('nip', $userId)->orWhere('email', $userId)->with('user')->first()?->user;
        }
        if (!$account) {
            $account = Siswa::where(function ($query) use ($userId) {
                $query->where('nisn', $userId)->orWhere('nis', $userId)->orWhere('email', $userId);
            })->with('user')->first()?->user;
        }

        if (!$account || !Hash::check($data['password'], $account->password_hash)) {
            return back()->withErrors(['user_id' => 'USER ID atau kata sandi salah.'])->onlyInput('user_id');
        }

        Auth::login($account, $request->boolean('remember'));
        $request->session()->regenerate();
        $account->forceFill(['terakhir_login' => now()])->save();

        return match (true) {
            $account->hasRole('siswa') => redirect()->route('siswa.dashboard'),
            $account->hasRole('wali-kelas') => redirect()->route('wali-kelas.murid.index'),
            $account->hasRole('kaprog') => redirect()->route('kaprog.murid-pkl.index'),
            $account->hasRole('pembimbing') => redirect()->route('pembimbing.murid.index'),
            $account->hasRole('hubin') => redirect()->route('hubin.persetujuan.index'),
            $account->hasRole('admin') => redirect()->route('admin.jurusan.index'),
            default => $this->logoutWithError($request),
        };
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'string', 'max:150'],
            'current_password' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $userId = trim($data['user_id']);
        $user = User::where('username', $userId)->orWhere('email', $userId)->first();
        if (!$user) {
            $user = Guru::where('nip', $userId)->orWhere('email', $userId)->with('user')->first()?->user;
        }
        if (!$user) {
            $user = Siswa::where(function ($query) use ($userId) {
                $query->where('nisn', $userId)->orWhere('nis', $userId)->orWhere('email', $userId);
            })->with('user')->first()?->user;
        }

        if (!$user || !Hash::check($data['current_password'], $user->password_hash)) {
            return back()->withErrors(['current_password' => 'USER ID atau password lama salah.'])->withInput();
        }

        $user->forceFill(['password_hash' => Hash::make($data['password'])])->save();

        return redirect()->route('login')->with('success', 'Kata sandi berhasil diubah. Silakan login dengan kata sandi baru.');
    }

    private function logoutWithError(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->withErrors([
            'user_id' => 'Akun Anda belum memiliki role yang dapat mengakses SIPRAK.',
        ]);
    }
}
