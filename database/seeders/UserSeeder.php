<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Buat akun superadmin di tabel users
        $user = User::create([
            'role_id' => 1, // Mengacu ke ID 1 (Administrator)
            'username' => 'superadmin',
            'password' => Hash::make('password123'),
        ]);

        // Hubungkan data ke tabel admins
        Admin::create([
            'user_id' => $user->id,
            'nama' => 'Super Administrator',
        ]);
    }
}
