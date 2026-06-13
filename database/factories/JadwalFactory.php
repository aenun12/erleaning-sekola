<?php

namespace Database\Factories;

use App\Models\Jadwal;
use Illuminate\Database\Eloquent\Factories\Factory;

class JadwalFactory extends Factory
{
    protected $model = Jadwal::class;

    public function definition(): array
    {
        $start = $this->faker->dateTimeBetween('08:00', '15:00');
        $end = (clone $start)->modify('+90 minutes');
        return [
            'guru_id' => null,
            'mapel_id' => null,
            'kelas_id' => null,
            'hari' => $this->faker->randomElement(['Senin','Selasa','Rabu','Kamis','Jumat']),
            'periode' => '08:00-09:30',
            'periode_text' => $start->format('H:i') . ' - ' . $end->format('H:i'),
            'periode_start' => $start->format('Y-m-d H:i:s'),
            'periode_end' => $end->format('Y-m-d H:i:s'),
        ];
    }
}
