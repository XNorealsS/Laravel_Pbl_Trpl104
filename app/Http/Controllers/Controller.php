<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

abstract class Controller
{
    /**
     * Memvalidasi dan memperbarui kata sandi pengguna yang sedang login.
     *
     * @return array{ok: bool, message: string}
     */
    protected function processPasswordUpdate(Request $request): array
    {
        $data = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:4|confirmed',
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 4 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $user = Pengguna::find((int) session('user.id_user'));
        if (!$user) {
            return ['ok' => false, 'message' => 'Akun pengguna tidak ditemukan.'];
        }

        if (empty($user->password) || !Hash::check($data['current_password'], $user->password)) {
            return ['ok' => false, 'message' => 'Kata sandi saat ini tidak sesuai.'];
        }

        $user->update(['password' => $data['password']]);

        return ['ok' => true, 'message' => 'Kata sandi berhasil diperbarui!'];
    }
}
