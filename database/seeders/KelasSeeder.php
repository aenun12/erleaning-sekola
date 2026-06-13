<?php

namespace Database\Seeders;

use App\Models\Kelas;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    /**
     * Data kelas sesuai kondisi nyata SMK Mathla'ul Anwar
     * (3 tingkat × 3 jurusan = 9 kelas)
     */
    public function run(): void
    {
        $kelas = [
            // Tingkat X
            ['nama_kelas' => 'X Akuntansi'],
            ['nama_kelas' => 'X DKV'],
            ['nama_kelas' => 'X TSM'],
            // Tingkat XI
            ['nama_kelas' => 'XI Akuntansi'],
            ['nama_kelas' => 'XI DKV'],
            ['nama_kelas' => 'XI TSM'],
            // Tingkat XII
            ['nama_kelas' => 'XII Akuntansi'],
            ['nama_kelas' => 'XII DKV'],
            ['nama_kelas' => 'XII TSM'],
        ];

        foreach ($kelas as $item) {
            Kelas::firstOrCreate(['nama_kelas' => $item['nama_kelas']]);
        }
    }
}
