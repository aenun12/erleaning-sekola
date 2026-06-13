<?php

namespace Database\Factories;

use App\Models\Materi;
use Illuminate\Database\Eloquent\Factories\Factory;

class MateriFactory extends Factory
{
    protected $model = Materi::class;

    public function definition(): array
    {
        return [
            'guru_id' => null,
            'kelas_id' => null,
            'mapel_id' => null,
            'judul' => $this->faker->sentence(3),
            'deskripsi' => $this->faker->paragraph(),
            'file_path' => null,
        ];
    }
}
