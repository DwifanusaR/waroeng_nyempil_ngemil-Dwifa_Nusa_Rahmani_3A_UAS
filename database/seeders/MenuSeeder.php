<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $makanan = Kategori::where('nama_kategori', 'Makanan')->value('id');
        $camilan = Kategori::where('nama_kategori', 'Camilan')->value('id');
        $minuman = Kategori::where('nama_kategori', 'Minuman')->value('id');

        $daftarMenu = [
            [
                'kategori_id' => $minuman,
                'nama_menu' => 'Avocado',
                'harga' => 20000,
                'stok' => 20,
                'gambar' => null,
            ],
            [
                'kategori_id' => $camilan,
                'nama_menu' => 'Bubur Sumsum',
                'harga' => 10000,
                'stok' => 20,
                'gambar' => null,
            ],
            [
                'kategori_id' => $camilan,
                'nama_menu' => 'Cireng Rujak',
                'harga' => 20000,
                'stok' => 20,
                'gambar' => null,
            ],
            [
                'kategori_id' => $camilan,
                'nama_menu' => 'Lumpia Basah',
                'harga' => 15000,
                'stok' => 20,
                'gambar' => null,
            ],
            [
                'kategori_id' => $camilan,
                'nama_menu' => 'Wonton',
                'harga' => 15000,
                'stok' => 20,
                'gambar' => null,
            ],
            [
                'kategori_id' => $minuman,
                'nama_menu' => 'Nescafe Milli',
                'harga' => 20000,
                'stok' => 20,
                'gambar' => null,
            ],
            [
                'kategori_id' => $camilan,
                'nama_menu' => 'Pisang Coklat Lumer',
                'harga' => 25000,
                'stok' => 20,
                'gambar' => null,
            ],
            [
                'kategori_id' => $camilan,
                'nama_menu' => 'Roti Bakar',
                'harga' => 20000,
                'stok' => 20,
                'gambar' => null,
            ],
            [
                'kategori_id' => $camilan,
                'nama_menu' => 'Siomay',
                'harga' => 15000,
                'stok' => 20,
                'gambar' => null,
            ],
            [
                'kategori_id' => $camilan,
                'nama_menu' => 'Tahu Gejrot',
                'harga' => 20000,
                'stok' => 20,
                'gambar' => null,
            ],
            [
                'kategori_id' => $minuman,
                'nama_menu' => 'Tiramisu Latte',
                'harga' => 25000,
                'stok' => 20,
                'gambar' => null,
            ],
            [
                'kategori_id' => $camilan,
                'nama_menu' => 'Gabin Ice Cream',
                'harga' => 20000,
                'stok' => 20,
                'gambar' => null,
            ],
            [
                'kategori_id' => $camilan,
                'nama_menu' => 'Klepon Gula Aren',
                'harga' => 20000,
                'stok' => 20,
                'gambar' => null,
            ],
            [
                'kategori_id' => $camilan,
                'nama_menu' => 'Croffle',
                'harga' => 25000,
                'stok' => 20,
                'gambar' => null,
            ],
            [
                'kategori_id' => $makanan,
                'nama_menu' => 'Mie Goreng Nyemek',
                'harga' => 25000,
                'stok' => 20,
                'gambar' => null,
            ],
        ];

        foreach ($daftarMenu as $menu) {
            Menu::factory()->create($menu);
        }
    }
}
