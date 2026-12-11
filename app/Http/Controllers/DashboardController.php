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

        // Menghitung makanan yang tersedia
        $makananTersedia = Menu::where('stok', '>', 0)->count();

        // Menghitung makanan yang habis
        $makananHabis = Menu::where('stok', '<=', 0)->count();

        // Menghitung jumlah transaksi hari ini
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
