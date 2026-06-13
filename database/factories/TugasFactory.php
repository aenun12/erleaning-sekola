<?php

namespace Database\Factories;

use App\Models\Tugas;
use Illuminate\Database\Eloquent\Factories\Factory;

class TugasFactory extends Factory
{
    protected $model = Tugas::class;

    public function definition(): array
    {
        return [
            'guru_id' => null,
            'kelas_id' => null,
            'mapel_id' => null,
            'judul' => $this->faker->sentence(4),
            'deskripsi' => $this->faker->paragraph(),
            'file_path' => null,
            'batas_waktu' => $this->faker->dateTimeBetween('-10 days', '+10 days'),
        ];
    }
}
