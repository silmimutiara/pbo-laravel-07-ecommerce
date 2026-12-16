<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ProfileService
{
    /**
     * Memperbarui data profil pengguna beserta unggahan foto avatar jika ada.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateProfile(User $user, array $data, ?UploadedFile $avatarFile = null): User
    {
        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
        ];

        if ($avatarFile !== null) {
            $uploadDir = public_path('uploads/avatars');
            if (! File::exists($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true);
            }

            if ($user->avatar && File::exists(public_path($user->avatar))) {
                File::delete(public_path($user->avatar));
            }

            $filename = 'avatar-' . $user->id . '-' . Str::random(10) . '.' . $avatarFile->getClientOriginalExtension();
            $avatarFile->move($uploadDir, $filename);
            $payload['avatar'] = 'uploads/avatars/' . $filename;
        }

        $user->update($payload);

        return $user->fresh();
    }

    /**
     * Memperbarui password pengguna menggunakan hashing Laravel.
     */
    public function updatePassword(User $user, string $newPassword): User
    {
        $user->update([
            'password' => Hash::make($newPassword),
        ]);

        return $user->fresh();
    }
}
