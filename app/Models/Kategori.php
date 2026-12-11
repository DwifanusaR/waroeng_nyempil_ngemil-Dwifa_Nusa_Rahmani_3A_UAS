<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Menu;

class Kategori extends Model
{
    // Nama tabel
    protected $table = 'kategori';

    // Kolom yang boleh diisi
    protected $fillable = [
        'nama_kategori'
    ];

    // Satu kategori memiliki banyak menu
    public function menu()
    {
        return $this->hasMany(Menu::class, 'kategori_id', 'id');
    }
}
