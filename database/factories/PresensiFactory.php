<?php

namespace Database\Factories;

use App\Models\Presensi;
use Illuminate\Database\Eloquent\Factories\Factory;

class PresensiFactory extends Factory
{
    protected $model = Presensi::class;

    public function definition(): array
    {
        return [
            'siswa_id' => null,
            'jadwal_id' => null,
            'status' => $this->faker->randomElement(['hadir','sakit','ijin','alpa']),
            'keterangan' => null,
        ];
    }
}
