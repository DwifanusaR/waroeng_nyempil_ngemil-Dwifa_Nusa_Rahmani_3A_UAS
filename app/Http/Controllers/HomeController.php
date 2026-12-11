<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function beranda()
    {
        // Mengambil 4 menu rekomendasi yang stoknya tersedia
        $rekomendasi = Menu::with('kategori')
                            ->where('stok', '>', 0)
                            ->orderBy('nama_menu')
                            ->take(4)
                            ->get();

        return view('user.beranda', compact('rekomendasi'));
    }

    public function katalogMakanan(Request $request)
    {
        // Mengambil kata kunci pencarian
        $search = $request->input('search');

        // Mengambil data makanan berdasarkan pencarian
        $menu = Menu::with('kategori')
                    ->when($search, function ($query, $search) {
                        $query->where('nama_menu', 'like', '%' . $search . '%');
                    })
                    ->orderBy('nama_menu')
                    ->get();

        return view('user.katalog-makanan', compact(
            'menu',
            'search'
        ));
    }
}
