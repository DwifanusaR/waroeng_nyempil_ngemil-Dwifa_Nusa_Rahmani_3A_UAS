<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailTransaksi extends Model
{
    protected $table = 'detail_transaksi';

    protected $primaryKey = 'id_detail_transaksi';

    protected $fillable = [
        'transaksi_id',
        'menu_id',
        'nama_menu',
        'harga',
        'jumlah',
        'subtotal',
    ];

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(
            Transaksi::class,
            'transaksi_id',
            'id_transaksi'
        );
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(
            Menu::class,
            'menu_id',
            'id_menu'
        );
    }
}
