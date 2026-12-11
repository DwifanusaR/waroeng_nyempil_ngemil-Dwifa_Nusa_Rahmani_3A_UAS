<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    // ==========================================
    // MENAMPILKAN HALAMAN CHECKOUT
    // ==========================================

    public function index()
    {
        $keranjang = session()->get('keranjang', []);

        if (count($keranjang) == 0) {
            return redirect()->route('user.keranjang.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        $totalHarga = collect($keranjang)->sum(function ($item) {
            return $item['harga'] * $item['jumlah'];
        });

        return view('user.checkout', compact(
            'keranjang',
            'totalHarga'
        ));
    }

    // ==========================================
    // MEMPROSES PESANAN CHECKOUT
    // ==========================================

    public function store(Request $request)
    {
        $keranjang = session()->get('keranjang', []);

        if (count($keranjang) == 0) {
            return redirect()->route('user.keranjang.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        $request->validate([
            'catatan' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($keranjang, $request) {

            $detailPesanan = [];
            $totalHarga = 0;

            foreach ($keranjang as $item) {

                $menu = Menu::where('id_menu', $item['menu_id'])
                    ->lockForUpdate()
                    ->first();

                if (!$menu) {
                    throw ValidationException::withMessages([
                        'keranjang' => 'Salah satu makanan sudah tidak tersedia.'
                    ]);
                }

                $jumlah = (int) $item['jumlah'];

                if ($jumlah < 1 || $jumlah > $menu->stok) {
                    throw ValidationException::withMessages([
                        'keranjang' => 'Stok ' . $menu->nama_menu .
                            ' tidak mencukupi. Silakan periksa keranjang.'
                    ]);
                }

                $subtotal = $menu->harga * $jumlah;

                $totalHarga += $subtotal;

                $detailPesanan[] = [
                    'menu' => $menu,
                    'nama_menu' => $menu->nama_menu,
                    'harga' => $menu->harga,
                    'jumlah' => $jumlah,
                    'subtotal' => $subtotal,
                ];
            }

            $transaksi = Transaksi::create([
                'user_id' => Auth::id(),
                'kode_transaksi' => 'TRX-' . now()->format('YmdHis') .
                    '-' . Str::upper(Str::random(4)),
                'total_harga' => $totalHarga,
                'status' => 'diproses',
                'catatan' => $request->catatan,
            ]);

            foreach ($detailPesanan as $detail) {

                $transaksi->detailTransaksi()->create([
                    'menu_id' => $detail['menu']->id_menu,
                    'nama_menu' => $detail['nama_menu'],
                    'harga' => $detail['harga'],
                    'jumlah' => $detail['jumlah'],
                    'subtotal' => $detail['subtotal'],
                ]);

                $detail['menu']->decrement('stok', $detail['jumlah']);
            }

        });

        session()->forget('keranjang');

        return redirect()->route('user.beranda')
            ->with('success', 'Pesanan berhasil dibuat. Terima kasih sudah berbelanja!');
    }
}
