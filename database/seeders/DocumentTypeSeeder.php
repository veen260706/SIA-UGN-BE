<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DocumentType;

class DocumentTypeSeeder extends Seeder
{
    public function run(): void
    {
        $documentTypes = [
            [
                'document_name' => 'KTP atau Kitas',  // Pastikan SAMA dengan yang dicari frontend
                'description' => 'Kartu Tanda Penduduk atau Kartu Izin Tinggal Terbatas untuk WNA',
                'is_mandatory' => true,
                'is_active' => true,
            ],
            [
                'document_name' => 'Akta Kelahiran',
                'description' => 'Akta Kelahiran yang dikeluarkan oleh Dinas Kependudukan',
                'is_mandatory' => true,
                'is_active' => true,
            ],
            [
                'document_name' => 'Kartu Keluarga',
                'description' => 'Kartu Keluarga (KK)',
                'is_mandatory' => false,
                'is_active' => true,
            ],
            [
                'document_name' => 'Ijazah',
                'description' => 'Ijazah pendidikan terakhir',
                'is_mandatory' => true,
                'is_active' => true,
            ],
            [
                'document_name' => 'Transkrip Nilai',
                'description' => 'Transkrip nilai pendidikan terakhir',
                'is_mandatory' => false,
                'is_active' => true,
            ],
            [
                'document_name' => 'SKL',
                'description' => 'Surat Keterangan Lulus (jika ijazah belum terbit)',
                'is_mandatory' => false, 
                'is_active' => true,
            ],
            [
                'document_name' => 'Sertifikat Prestasi',
                'description' => 'Sertifikat prestasi akademik atau non-akademik',
                'is_mandatory' => false,
                'is_active' => true,
            ],
        ];

        foreach ($documentTypes as $type) {
            DocumentType::updateOrCreate(
                ['document_name' => $type['document_name']],  // ✅ Cek by document_name
                $type
            );
        }

        $this->command->info('✅ Document types seeded successfully!');
        $this->command->info('📊 Total: ' . DocumentType::count() . ' document types');
    }
}