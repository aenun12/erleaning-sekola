<?php

namespace Database\Factories;

use App\Models\MataPelajaran;
use Illuminate\Database\Eloquent\Factories\Factory;

class MataPelajaranFactory extends Factory
{
    protected $model = MataPelajaran::class;

    public function definition(): array
    {
        return [
            'kode_mapel' => strtoupper($this->faker->unique()->lexify('MP???')),
            'nama_mapel' => $this->faker->unique()->word() . ' ' . $this->faker->randomElement(['Dasar','Lanjut','Praktik']),
            'deskripsi' => $this->faker->sentence(),
        ];
    }
}
