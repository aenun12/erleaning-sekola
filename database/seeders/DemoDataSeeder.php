<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\User;
use App\Models\MataPelajaran;
use App\Models\Materi;
use App\Models\Tugas;
use App\Models\PengumpulanTugas;
use App\Models\Nilai;
use App\Models\Jadwal;
use App\Models\Presensi;
use App\Models\Kelas;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Create predictable test accounts for QA
        $sampleGuruUser = User::create([
            'role_id' => 2,
            'username' => 'guru_demo',
            'password' => bcrypt('password'),
        ]);
        \App\Models\Guru::create([
            'user_id' => $sampleGuruUser->id,
            'nip' => '197200000001',
            'nama' => 'Guru Demo',
        ]);

        $sampleSiswaUser = User::create([
            'role_id' => 3,
            'username' => 'siswa_demo',
            'password' => bcrypt('password'),
        ]);
        \App\Models\Siswa::create([
            'user_id' => $sampleSiswaUser->id,
            'kelas_id' => Kelas::first()->id ?? null,
            'nis' => '2000001',
            'nama' => 'Siswa Demo',
        ]);

        // Create a few teachers
        $gurus = Guru::factory()->count(6)->create();

        // Create some subjects
        $mapels = MataPelajaran::factory()->count(8)->create();

        // Assign materials for each mapel and random guru
        foreach ($mapels as $mapel) {
            Materi::factory()->count(3)->create([
                'mapel_id' => $mapel->id,
                'guru_id' => $gurus->random()->id,
                'kelas_id' => Kelas::inRandomOrder()->first()->id,
            ]);
        }

        // Create students and assign to classes
        $kelas = Kelas::all();
        $siswas = Siswa::factory()->count(60)->create()->each(function($s) use ($kelas){
            $s->kelas_id = $kelas->random()->id;
            $s->save();
        });

        // Create tasks for random guru/mapel/kelas
        $tugas = Tugas::factory()->count(40)->make()->each(function($t) use ($gurus, $mapels, $kelas) {
            $t->guru_id = $gurus->random()->id;
            $t->mapel_id = $mapels->random()->id;
            $t->kelas_id = $kelas->random()->id;
            $t->save();
        });

        // Some students submit tasks
        foreach ($tugas as $task) {
            // Randomly select some students from the task class
            $students = Siswa::where('kelas_id', $task->kelas_id)->inRandomOrder()->take(rand(3,8))->get();
            foreach ($students as $st) {
                $peng = PengumpulanTugas::factory()->create([
                    'siswa_id' => $st->id,
                    'tugas_id' => $task->id,
                ]);

                // Randomly grade some submissions
                if (rand(0,1)) {
                    Nilai::factory()->create([
                        'pengumpulan_id' => $peng->id,
                        'nilai' => rand(50, 100),
                    ]);
                }
            }
        }

        // Create jadwals for classes
        foreach ($kelas as $k) {
            for ($d=0;$d<5;$d++) {
                Jadwal::factory()->create([
                    'kelas_id' => $k->id,
                    'guru_id' => $gurus->random()->id,
                    'mapel_id' => $mapels->random()->id,
                ]);
            }
        }

        // Create presensi entries for today's jadwal (some random statuses)
        $todayJadwal = Jadwal::inRandomOrder()->take(10)->get();
        foreach ($todayJadwal as $jd) {
            $students = Siswa::where('kelas_id', $jd->kelas_id)->inRandomOrder()->take(10)->get();
            foreach ($students as $s) {
                Presensi::factory()->create([
                    'siswa_id' => $s->id,
                    'jadwal_id' => $jd->id,
                ]);
            }
        }
    }
}
