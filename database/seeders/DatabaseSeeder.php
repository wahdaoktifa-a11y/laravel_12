<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat Akun Admin
        User::create([
            'name'     => 'Admin HMIT',
            'email'    => 'admin@hmit.com', // GANTI DENGAN EMAIL ANDA
            'password' => Hash::make('admin123'), // GANTI DENGAN PASSWORD ANDA
            'role'     => 'admin',
        ]);

        // Membuat Akun Mahasiswa
        User::create([
            'name'     => 'Mahasiswa Baru',
            'email'    => 'maba@gmail.com', // GANTI DENGAN EMAIL ANDA
            'password' => Hash::make('maba123'), // GANTI DENGAN PASSWORD ANDA
            'role'     => 'mahasiswa',
        ]);
    }
}