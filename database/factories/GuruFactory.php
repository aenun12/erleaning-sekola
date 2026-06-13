<?php

namespace Database\Factories;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class GuruFactory extends Factory
{
    protected $model = Guru::class;

    public function definition(): array
    {
        $name = $this->faker->name();
        $user = User::factory()->create([
            'role_id' => 2, // Guru
            'username' => $this->faker->unique()->userName(),
        ]);

        return [
            'user_id' => $user->id,
            'nip' => (string) $this->faker->unique()->numerify('1972########'),
            'nama' => $name,
        ];
    }
}
