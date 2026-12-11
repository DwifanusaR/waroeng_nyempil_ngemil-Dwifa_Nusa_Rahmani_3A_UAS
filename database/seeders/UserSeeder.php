<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // AKUN ADMIN
        if (!DB::table('users')->where('email', 'admin@waroeng.test')->exists()) {
            DB::table('users')->insert([
                'name' => 'Admin Waroeng',
                'email' => 'admin@waroeng.test',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // AKUN PENGUNJUNG
        if (!DB::table('users')->where('email', 'pengunjung@waroeng.test')->exists()) {
            DB::table('users')->insert([
                'name' => 'Pengunjung Waroeng',
                'email' => 'pengunjung@waroeng.test',
                'password' => Hash::make('pengunjung12345'),
                'role' => 'pengunjung',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
