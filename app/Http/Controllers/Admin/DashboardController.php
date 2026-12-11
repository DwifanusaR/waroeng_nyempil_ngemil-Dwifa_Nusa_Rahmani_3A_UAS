<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung total makanan
        $totalMakanan = Menu::count();

        // Menghitung makanan tersedia
        $makananTersedia = Menu::where('stok', '>', 0)->count();

        // Menghitung makanan habis
        $makananHabis = Menu::where('stok', '<=', 0)->count();

        // Menghitung transaksi hari ini
        $transaksiHariIni = Transaksi::whereDate(
            'created_at',
            now()->toDateString()
        )->count();

        return view('admin.dashboard', compact(
            'totalMakanan',
            'makananTersedia',
            'makananHabis',
            'transaksiHariIni'
        ));
    }
}
