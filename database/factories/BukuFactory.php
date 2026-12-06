<?php

namespace Database\Factories;

use App\Models\Buku;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Buku> */
class BukuFactory extends Factory
{
    protected $model = Buku::class;

    public function definition(): array
    {
        return [
            'judul' => fake()->sentence(3),
            'penulis' => fake()->name(),
            'penerbit' => fake()->company(),
            'tahun' => fake()->numberBetween(2000, 2025),
            'isbn' => fake()->numerify('978##########'),
            'stok' => 5,
            'gambar' => null,
        ];
    }
}
