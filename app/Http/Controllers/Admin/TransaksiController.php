<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    // ==========================================
    // MENAMPILKAN DATA TRANSAKSI
    // ==========================================

    public function index()
    {
        $transaksi = Transaksi::with(['user', 'detailTransaksi'])
            ->latest()
            ->get();

        return view('admin.transaksi', compact('transaksi'));
    }

    // ==========================================
    // MENAMPILKAN DETAIL TRANSAKSI
    // ==========================================

    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['user', 'detailTransaksi']);

        return view('admin.detail-transaksi', compact('transaksi'));
    }

    // ==========================================
    // MENGUBAH STATUS TRANSAKSI
    // ==========================================

    public function update(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'status' => 'required|in:diproses,selesai',
        ]);

        $transaksi->update([
            'status' => $request->status,
        ]);

        return redirect()->route('admin.transaksi.index')
            ->with('success', 'Status transaksi berhasil diperbarui.');
    }
}
