<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<User> */
class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'username' => fake()->unique()->numerify('##########'),
            'password' => 'password',      // di-hash otomatis oleh cast pada model User
            'role' => 'mahasiswa',
            'wajib_ganti_password' => false,
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => ['role' => 'admin', 'username' => 'admin'.fake()->unique()->numerify('###')]);
    }
}
