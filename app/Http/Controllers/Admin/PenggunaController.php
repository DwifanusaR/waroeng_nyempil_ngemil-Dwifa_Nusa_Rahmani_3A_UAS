<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class PenggunaController extends Controller
{
    public function index()
    {
        $pengguna = User::select('id', 'name', 'email', 'role')
                        ->orderBy('name')
                        ->get();

        return view('admin.pengguna.index', compact('pengguna'));
    }
}