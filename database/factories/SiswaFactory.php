<?php

namespace Database\Factories;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SiswaFactory extends Factory
{
    protected $model = Siswa::class;

    public function definition(): array
    {
        $name = $this->faker->name();
        $user = User::factory()->create([
            'role_id' => 3, // Siswa
            'username' => $this->faker->unique()->userName(),
        ]);

        return [
            'user_id' => $user->id,
            'kelas_id' => null, // assign later in seeder
            'nis' => (string) $this->faker->unique()->numerify('20#####'),
            'nama' => $name,
        ];
    }
}
