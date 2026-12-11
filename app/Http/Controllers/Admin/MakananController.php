<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Kategori;
use Illuminate\Http\Request;

class MakananController extends Controller
{
    // Menampilkan daftar makanan, pencarian, dan pagination
    public function index(Request $request)
    {
        $menu = Menu::with('kategori')
                    ->when($request->q, fn ($query, $cari) => $query->where('nama_menu', 'like', "%{$cari}%"))
                    ->orderBy('nama_menu')
                    ->paginate(10)
                    ->withQueryString();

        return view('admin.data-makanan', compact('menu'));
    }

    // Menampilkan form tambah makanan
    public function create()
    {
        $menu = new Menu();
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('admin.data-makanan.create', compact('menu', 'kategori'));
    }

    // Menyimpan makanan baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'nama_menu' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $namaGambar = $request->file('gambar')->hashName();

            $request->file('gambar')->move(
                public_path('gambar_makanan'),
                $namaGambar
            );

            $data['gambar'] = $namaGambar;
        }

        Menu::create($data);

        return redirect()->route('admin.data-makanan.index')
            ->with('success', 'Makanan berhasil ditambahkan.');
    }

    // Menampilkan detail makanan
    public function show(Menu $menu)
    {
        $menu->load('kategori');

        return view('admin.data-makanan.show', compact('menu'));
    }

    // Menampilkan form edit makanan
    public function edit(Menu $menu)
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('admin.data-makanan.edit', compact('menu', 'kategori'));
    }

    // Memperbarui makanan
    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'nama_menu' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $namaGambar = $request->file('gambar')->hashName();

            $request->file('gambar')->move(
                public_path('gambar_makanan'),
                $namaGambar
            );

            $data['gambar'] = $namaGambar;
        }

        $menu->update($data);

        return redirect()->route('admin.data-makanan.index')
            ->with('success', 'Data makanan berhasil diperbarui.');
    }

    // Menghapus makanan
    public function destroy(Menu $menu)
    {
        $namaMenu = $menu->nama_menu;

        $menu->delete();

        return redirect()->route('admin.data-makanan.index')
            ->with('success', 'Makanan ' . $namaMenu . ' berhasil dihapus.');
    }
}
