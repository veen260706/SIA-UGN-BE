<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // Pastikan Model User di-import
use Illuminate\Support\Facades\Hash; // Import Hash

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus admin lama jika ada, untuk menghindari duplikat email/username
        User::where('role', 'admin')->delete();

        // Buat user admin baru
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@sia.global',
            'username' => 'admin',
            'password' => Hash::make('Admin123'), // Ganti 'password' dengan password yg aman
            'role' => 'admin',
            'is_active' => true,
        ]);
    }
}
