<?php

namespace App\Services;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SiswaService
{
    /**
     * Buat data siswa beserta akun user-nya dalam satu transaksi.
     */
    public function create(array $data): Siswa
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'role_id'  => 3, // Role: Siswa
                'username' => $data['username'],
                'password' => Hash::make($data['password']),
            ]);

            return Siswa::create([
                'user_id'  => $user->id,
                'kelas_id' => $data['kelas_id'],
                'nis'      => $data['nis'],
                'nama'     => $data['nama'],
            ]);
        });
    }

    /**
     * Perbarui data siswa dan akun user-nya dalam satu transaksi.
     */
    public function update(Siswa $siswa, array $data): Siswa
    {
        return DB::transaction(function () use ($siswa, $data) {
            $siswa->update([
                'nis'      => $data['nis'],
                'nama'     => $data['nama'],
                'kelas_id' => $data['kelas_id'],
            ]);

            $userData = ['username' => $data['username']];

            if (! empty($data['password'])) {
                $userData['password'] = Hash::make($data['password']);
            }

            $siswa->user->update($userData);

            return $siswa->fresh(['user', 'kelas']);
        });
    }

    /**
     * Hapus siswa beserta akun user-nya.
     * Cascade delete sudah diatur di migration.
     */
    public function delete(Siswa $siswa): void
    {
        DB::transaction(function () use ($siswa) {
            $siswa->user->delete();
        });
    }

    /**
     * Ambil daftar siswa dengan pencarian dan filter kelas opsional.
     */
    public function search(?string $keyword, ?int $kelasId = null)
    {
        return Siswa::with(['user', 'kelas'])
            ->when($keyword, function ($query, $keyword) {
                $query->where('nama', 'like', "%{$keyword}%")
                      ->orWhere('nis', 'like', "%{$keyword}%");
            })
            ->when($kelasId, function ($query, $kelasId) {
                $query->where('kelas_id', $kelasId);
            })
            ->orderBy('kelas_id')
            ->orderBy('nama')
            ->get();
    }

    /**
     * Ambil semua kelas untuk dropdown.
     */
    public function getAllKelas()
    {
        return Kelas::orderBy('nama_kelas')->get();
    }
}
