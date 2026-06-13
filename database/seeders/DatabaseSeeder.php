<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;
use App\Models\User;
use App\Models\Admin;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Models\MataPelajaran;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Membuat Data Role
        $roleAdmin = Role::firstOrCreate(['id' => 1], ['nama_role' => 'Administrator']);
        $roleGuru  = Role::firstOrCreate(['id' => 2], ['nama_role' => 'Guru']);
        $roleSiswa = Role::firstOrCreate(['id' => 3], ['nama_role' => 'Siswa']);

        // 2. Membuat Data Master Pendukung
        $tahunAjaran = TahunAjaran::firstOrCreate(
            [
                'tahun_ajaran' => '2025/2026',
                'semester' => 'ganjil'
            ], 
            [
                'is_aktif' => true
            ]
        );
        
        $kelas = Kelas::firstOrCreate(
            ['nama_kelas' => 'XII RPL 1']
        );

        $mapel = MataPelajaran::firstOrCreate(
            ['kode_mapel' => 'PWPB'], 
            ['nama_mapel' => 'Pemrograman Web dan Perangkat Bergerak'] 
        );

        // ====================================================================
        // 3. Membuat Akun Pengguna & Profil (BERDASARKAN USERNAME)
        // ====================================================================

        $defaultPassword = Hash::make('password123'); // Password seragam

        // --- A. Akun Administrator ---
        $userAdmin = User::firstOrCreate(
            ['username' => 'aeriz14'], // Menggunakan Username
            [
                'password' => $defaultPassword,
                'role_id' => $roleAdmin->id,
            ]
        );
        
        Admin::firstOrCreate(
            ['user_id' => $userAdmin->id],
            [
                'nip' => '199001012026011001',
                'nama' => 'Super Admin',
            ]
        );

        // --- B. Akun Guru ---
        $userGuru = User::firstOrCreate(
            ['username' => 'guru123'], // Menggunakan Username
            [
                'password' => $defaultPassword,
                'role_id' => $roleGuru->id,
            ]
        );
        
        Guru::firstOrCreate(
            ['user_id' => $userGuru->id],
            [
                'nip' => '198502022010011002',
                'nama' => 'Guru Contoh',
            ]
        );

        // --- C. Akun Siswa ---
        $userSiswa = User::firstOrCreate(
            ['username' => 'siswa123'], // Menggunakan Username
            [
                'password' => $defaultPassword,
                'role_id' => $roleSiswa->id,
            ]
        );
        
        Siswa::firstOrCreate(
            ['user_id' => $userSiswa->id],
            [
                'nis' => '0012345678',
                'nama' => 'Siswa Contoh',
                'kelas_id' => $kelas->id,
            ]
        );
    }
}