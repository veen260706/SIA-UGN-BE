<?php

namespace Database\Seeders;

// 👈 Import semua Seeder yang akan dipanggil
use Illuminate\Database\Seeder;
use Database\Seeders\ProgramSeeder;
use Database\Seeders\DocumentTypeSeeder;
use Database\Seeders\AdminSeeder; 
// 🔑 BARU: Import RegionSeeder
use Database\Seeders\RegionSeeder; 

class DatabaseSeeder extends Seeder
{
    /**
     * Jalankan semua seeder di sini.
     */
    public function run(): void
    {
        // Panggil semua seeder yang dibutuhkan untuk mengisi data master dan user admin/default
        $this->call([
            // Wajib untuk mengisi pilihan Program Studi di klien
            ProgramSeeder::class, 
            
            // Wajib untuk mengisi ID dokumen (KTP, Akta, KK)
            DocumentTypeSeeder::class,
            
            // Asumsi seeder ini ada untuk membuat akun Admin/Manager
            AdminSeeder::class, 
            
            // 🗺️ BARU: Mengisi data Master Wilayah (Provinsi & Kota/Kabupaten)
            RegionSeeder::class,
            
            // Tambahkan seeder lain di sini
        ]);
    }
}