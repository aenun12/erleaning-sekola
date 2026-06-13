<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::insert([
            ['nama_role' => 'Administrator'],
            ['nama_role' => 'Guru'],
            ['nama_role' => 'Siswa'],
        ]);
    }
}