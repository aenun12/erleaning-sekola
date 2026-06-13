<?php

namespace Database\Factories;

use App\Models\PengumpulanTugas;
use Illuminate\Database\Eloquent\Factories\Factory;

class PengumpulanTugasFactory extends Factory
{
    protected $model = PengumpulanTugas::class;

    public function definition(): array
    {
        return [
            'siswa_id' => null,
            'tugas_id' => null,
            'file_path' => null,
            'keterangan' => $this->faker->sentence(),
        ];
    }
}
