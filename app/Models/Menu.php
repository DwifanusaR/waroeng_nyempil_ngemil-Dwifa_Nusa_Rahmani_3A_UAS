<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'menu';

    protected $primaryKey = 'id_menu';

    protected $fillable = [
        'kategori_id',
        'nama_menu',
        'harga',
        'stok',
        'gambar'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id', 'id');
    }

    public function getGambarUrlAttribute()
    {
        // Jika gambar sudah di-upload melalui admin
        if ($this->gambar) {
            if (str_starts_with($this->gambar, 'storage/')) {
                return asset($this->gambar);
            }

            return asset('gambar_makanan/' . rawurlencode($this->gambar));
        }

        // Menggunakan gambar katalog lama
        $gambarLama = [
            'Avocado' => 'avocado .jpeg',
            'Bubur Sumsum' => 'Bubur_Sumsum_15000_6aeb1f1b79299.jpeg',
            'Cireng Rujak' => 'cireng rujak.jpeg',
            'Lumpia Basah' => 'lumpia basah .jpeg',
            'Wonton' => 'wonton jebew.jpeg',
            'Nescafe Milli' => 'nescafe millo.jpeg',
            'Pisang Coklat Lumer' => 'Pisang Coklat Lumer.jpeg',
            'Roti Bakar' => 'Roti Bakar Ngeunah.jpeg',
            'Siomay' => 'siomay.jpeg',
            'Siomay Bandung' => 'siomay.jpeg',
            'Tahu Gejrot' => 'Tahu Gejrot.jpeg',
            'Tiramisu Latte' => 'tiramsu_latte_coffie.jpeg',
            'Gabin Ice Cream' => 'Gabin ice cream.jpeg',
            'Klepon Gula Aren' => 'Kelepon gula aren.jpeg',
            'Croffle' => 'Croflle.jpeg',
            'Mie Goreng Nyemek' => 'Mie goreng nyemek.jpeg',
        ];

        $namaGambar = $gambarLama[$this->nama_menu] ?? null;

        if ($namaGambar) {
            return asset('gambar_makanan/' . rawurlencode($namaGambar));
        }

        return asset('assetsUser/img/course/1.png');
    }
}
