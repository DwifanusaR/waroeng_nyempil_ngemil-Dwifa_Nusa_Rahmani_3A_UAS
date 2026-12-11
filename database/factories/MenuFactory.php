<?php

namespace Database\Factories;

use App\Models\Kategori;
use Illuminate\Database\Eloquent\Factories\Factory;

class MenuFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kategori_id' => Kategori::inRandomOrder()->value('id'),
            'nama_menu' => fake()->word(),
            'harga' => fake()->numberBetween(10000, 25000),
            'stok' => fake()->numberBetween(5, 30),
            'gambar' => null,
        ];
    }
}
