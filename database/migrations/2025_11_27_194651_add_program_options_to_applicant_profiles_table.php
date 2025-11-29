<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applicant_profiles', function (Blueprint $table) {
            // Tambahkan kolom untuk Pilihan 2
            $table->unsignedBigInteger('id_program_2')->nullable()->after('id_program');
            // Tambahkan kolom untuk Pilihan 3
            $table->unsignedBigInteger('id_program_3')->nullable()->after('id_program_2');

            // Tambahkan Foreign Key (Opsional, tapi disarankan)
            $table->foreign('id_program_2')->references('id_program')->on('programs')->nullOnDelete();
            $table->foreign('id_program_3')->references('id_program')->on('programs')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('applicant_profiles', function (Blueprint $table) {
            $table->dropForeign(['id_program_2']);
            $table->dropForeign(['id_program_3']);
            $table->dropColumn('id_program_2');
            $table->dropColumn('id_program_3');
        });
    }
};