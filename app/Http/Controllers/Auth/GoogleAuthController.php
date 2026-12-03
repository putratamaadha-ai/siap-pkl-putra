<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

   public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable) {
             return redirect()->route('login.internal')
                ->withErrors(['username' => 'Gagal login menggunakan akun Google.']);
        }

        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if (! $user) {
            $baseUsername = Str::slug(Str::before($googleUser->getEmail() ?? $googleUser->getName() ?? 'peserta', '@'), '_');
            $username = $baseUsername !== '' ? $baseUsername : 'peserta';

            while (User::where('username', $username)->exists()) {
                $username = ($baseUsername !== '' ? $baseUsername : 'peserta').'_'.Str::lower(Str::random(4));
            }

            $user = User::create([
                'name' => $googleUser->getName() ?? $googleUser->getNickname() ?? 'Peserta PKL',
                'username' => $username,
                'email' => $googleUser->getEmail(),
                'password' => Hash::make(Str::random(24)),
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'role' => 'peserta',
                'is_active' => true,
            ]);
        } else {
            $updates = [];

            if (! $user->google_id) {
                $updates['google_id'] = $googleUser->getId();
            }

            if ($googleUser->getAvatar() && $user->avatar !== $googleUser->getAvatar()) {
                $updates['avatar'] = $googleUser->getAvatar();
            }

            if (! empty($updates)) {
                $user->update($updates);
            }
        }

        if (! $user->is_active) {
            return redirect()->route('login.internal')
                ->withErrors(['username' => 'Akun kamu sedang nonaktif.']);
        }

        Auth::login($user, true);
        request()->session()->regenerate();

        return match ($user->role) {
            'super_admin' => redirect()->route('super-admin.dashboard'),
            'admin_instansi' => redirect()->route('admin.dashboard'),
            default => redirect()->route('peserta.dashboard'),
        };
    }
}