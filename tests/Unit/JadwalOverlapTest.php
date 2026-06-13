<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Role;
use App\Models\User;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Jadwal;

class JadwalOverlapTest extends TestCase
{
    use RefreshDatabase;

    public function test_overlap_detection_true_and_false()
    {
        // prepare minimal data
        $kelas = Kelas::create(['nama_kelas' => 'X IPA']);
        $roleGuru = Role::create(['nama_role' => 'Guru']);

        $user = User::create([
            'role_id' => $roleGuru->id,
            'username' => 'guru1',
            'password' => bcrypt('password'),
        ]);

        $guru = Guru::create([
            'user_id' => $user->id,
            'nip' => '10001',
            'nama' => 'Pak Guru',
        ]);

        $mapel = MataPelajaran::create([
            'kode_mapel' => 'MP001',
            'nama_mapel' => 'Matematika',
        ]);

        // existing jadwal: 08:00 - 09:00 on senin
        Jadwal::create([
            'guru_id' => $guru->id,
            'mapel_id' => $mapel->id,
            'kelas_id' => $kelas->id,
            'hari' => 'senin',
            'periode_text' => '08:00 - 09:00',
            'periode_start' => '08:00',
            'periode_end' => '09:00',
        ]);

        // overlapping interval should be detected (08:30 - 09:30)
        $start = '08:30';
        $end = '09:30';

        $conflict = Jadwal::where('guru_id', $guru->id)
            ->where('hari', 'senin')
            ->whereRaw('( ? < periode_end AND ? > periode_start )', [$start, $end])
            ->exists();

        $this->assertTrue($conflict, 'Expected overlap to be detected for 08:30-09:30');

        // touching at boundary 09:00-10:00 should NOT be considered overlapping with 08:00-09:00
        $start2 = '09:00';
        $end2 = '10:00';

        $conflict2 = Jadwal::where('guru_id', $guru->id)
            ->where('hari', 'senin')
            ->whereRaw('( ? < periode_end AND ? > periode_start )', [$start2, $end2])
            ->exists();

        $this->assertFalse($conflict2, 'Expected no overlap when new start equals existing end');
    }
}
