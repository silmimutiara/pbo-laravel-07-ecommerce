<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    /**
     * Mendaftarkan akun pembeli (role 'user') baru dengan password ter-hash dan keranjang awal.
     *
     * @param  array<string, mixed>  $data
     */
    public function register(array $data): User
    {
        $user = DB::transaction(function () use ($data): User {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'role' => 'user',
                'password' => Hash::make($data['password']),
            ]);

            Cart::firstOrCreate(['user_id' => $user->id]);

            return $user;
        });

        Auth::login($user);

        return $user;
    }

    /**
     * Memproses autentikasi login menggunakan guard web Laravel.
     *
     * @param  array{email: string, password: string}  $credentials
     */
    public function attemptLogin(array $credentials, bool $remember = false): bool
    {
        return Auth::attempt($credentials, $remember);
    }

    /**
     * Mengakhiri sesi pengguna dan meregenerasi token CSRF.
     */
    public function logout(Request $request): void
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
