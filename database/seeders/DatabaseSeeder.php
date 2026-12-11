<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Urutan penting: kategori harus dibuat terlebih dahulu
        $this->call([
            KategoriSeeder::class,
            MenuSeeder::class,
        ]);
    }
}
