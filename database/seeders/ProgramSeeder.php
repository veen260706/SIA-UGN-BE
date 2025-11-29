<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Program;

class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'name_program' => 'Teknik Informatika S1',  // ✅ Sesuai kolom database
                'code_program' => 'TI-S1',                  // ✅ Tambahan (opsional)
                'description' => 'Program Studi bidang ilmu komputer dan perangkat lunak.',
                'is_active' => true,
            ],
            [
                'name_program' => 'Sistem Informasi S1',
                'code_program' => 'SI-S1',
                'description' => 'Program Studi bidang integrasi sistem dan bisnis.',
                'is_active' => true,
            ],
            [
                'name_program' => 'Manajemen S1',
                'code_program' => 'MJ-S1',
                'description' => 'Program Studi bidang manajemen bisnis.',
                'is_active' => true,
            ],
        ];

        foreach ($programs as $program) {
            Program::updateOrCreate(
                ['name_program' => $program['name_program']],  // ✅ Cek by name_program
                $program
            );
        }

        $this->command->info('✅ Programs seeded successfully!');
        $this->command->info('📊 Total: ' . Program::count() . ' programs');
    }
}