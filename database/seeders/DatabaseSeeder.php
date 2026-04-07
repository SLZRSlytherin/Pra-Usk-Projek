<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Membuat Akun Admin
        User::create([
            'name' => 'Admin Buku Kiri',
            'email' => 'admin@bukukiri.com',
            'password' => Hash::make('admin123'), 
            'role' => 'admin',
            'address' => 'Jl. Budi Utama No. 17',
            'phone' => '081234567890'
        ]);
    }
}
