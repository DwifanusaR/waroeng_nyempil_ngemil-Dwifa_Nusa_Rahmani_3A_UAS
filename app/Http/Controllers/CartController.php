<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $keranjang = session()->get('keranjang', []);

        $totalHarga = collect($keranjang)->sum(function ($item) {
            return $item['harga'] * $item['jumlah'];
        });

        return view('user.keranjang', compact(
            'keranjang',
            'totalHarga'
        ));
    }

    public function store(Menu $menu)
    {
        if ($menu->stok <= 0) {
            return $this->cartResponse(
                request(),
                false,
                'Stok makanan sedang habis.',
                $menu
            );
        }

        $keranjang = session()->get('keranjang', []);
        $id = $menu->id_menu;

        $jumlahSekarang = $keranjang[$id]['jumlah'] ?? 0;

        if ($jumlahSekarang + 1 > $menu->stok) {
            return $this->cartResponse(
                request(),
                false,
                'Jumlah pesanan melebihi stok yang tersedia.',
                $menu
            );
        }

        $keranjang[$id] = [
            'menu_id' => $menu->id_menu,
            'nama_menu' => $menu->nama_menu,
            'harga' => $menu->harga,
            'gambar' => $menu->gambar,
            'jumlah' => $jumlahSekarang + 1,
        ];

        session()->put('keranjang', $keranjang);

        return $this->cartResponse(
            request(),
            true,
            $menu->nama_menu . ' ditambahkan ke keranjang.',
            $menu
        );
    }

    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $keranjang = session()->get('keranjang', []);
        $id = $menu->id_menu;

        if (!isset($keranjang[$id])) {
            return response()->json([
                'success' => false,
                'message' => 'Makanan tidak ditemukan di keranjang.',
            ], 404);
        }

        if ($request->jumlah > $menu->stok) {
            return response()->json([
                'success' => false,
                'message' => 'Jumlah pesanan melebihi stok yang tersedia.',
            ], 422);
        }

        $keranjang[$id]['jumlah'] = (int) $request->jumlah;

        session()->put('keranjang', $keranjang);

        return $this->cartResponse(
            $request,
            true,
            'Jumlah pesanan berhasil diperbarui.',
            $menu
        );
    }

    public function destroy(Menu $menu)
    {
        $keranjang = session()->get('keranjang', []);

        unset($keranjang[$menu->id_menu]);

        session()->put('keranjang', $keranjang);

        return $this->cartResponse(
            request(),
            true,
            $menu->nama_menu . ' dihapus dari keranjang.',
            $menu
        );
    }

    private function cartResponse(
        Request $request,
        bool $success,
        string $message,
        Menu $menu
    ) {
        $keranjang = session()->get('keranjang', []);

        $jumlah = $keranjang[$menu->id_menu]['jumlah'] ?? 0;

        $totalItem = collect($keranjang)->sum(function ($item) {
            return $item['jumlah'];
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success' => $success,
                'message' => $message,
                'menu_id' => $menu->id_menu,
                'jumlah' => $jumlah,
                'total_item' => $totalItem,
            ], $success ? 200 : 422);
        }

        return back()->with(
            $success ? 'success' : 'error',
            $message
        );
    }
}
