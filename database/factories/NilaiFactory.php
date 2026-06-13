<?php

namespace Database\Factories;

use App\Models\Nilai;
use Illuminate\Database\Eloquent\Factories\Factory;

class NilaiFactory extends Factory
{
    protected $model = Nilai::class;

    public function definition(): array
    {
        return [
            'pengumpulan_id' => null,
            'nilai' => $this->faker->numberBetween(40, 100),
            'keterangan' => null,
        ];
    }
}
