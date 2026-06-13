<?php

namespace App\Services;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class GuruService
{
    /**
     * Buat data guru beserta akun user-nya dalam satu transaksi.
     */
    public function create(array $data): Guru
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'role_id'  => 2, // Role: Guru
                'username' => $data['username'],
                'password' => Hash::make($data['password']),
            ]);

            return Guru::create([
                'user_id' => $user->id,
                'nip'     => $data['nip'],
                'nama'    => $data['nama'],
            ]);
        });
    }

    /**
     * Perbarui data guru dan akun user-nya dalam satu transaksi.
     */
    public function update(Guru $guru, array $data): Guru
    {
        return DB::transaction(function () use ($guru, $data) {
            $guru->update([
                'nip'  => $data['nip'],
                'nama' => $data['nama'],
            ]);

            $userData = ['username' => $data['username']];

            if (! empty($data['password'])) {
                $userData['password'] = Hash::make($data['password']);
            }

            $guru->user->update($userData);

            return $guru->fresh('user');
        });
    }

    /**
     * Hapus guru beserta akun user-nya.
     * Cascade delete sudah diatur di migration, cukup hapus user.
     */
    public function delete(Guru $guru): void
    {
        DB::transaction(function () use ($guru) {
            $guru->user->delete();
        });
    }

    /**
     * Ambil daftar guru dengan pencarian opsional.
     */
    public function search(?string $keyword)
    {
        return Guru::with('user')
            ->when($keyword, function ($query, $keyword) {
                $query->where('nama', 'like', "%{$keyword}%")
                      ->orWhere('nip', 'like', "%{$keyword}%");
            })
            ->orderBy('nama')
            ->get();
    }
}
