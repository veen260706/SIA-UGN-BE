<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applicant_profiles', function (Blueprint $table) {
            $table->id('id_profile'); 
            $table->unsignedBigInteger('id_user'); // WAJIB DIISI DARI BACKEND
            
            // 🚨 PERBAIKAN FOREIGN KEY ID_PROGRAM
            // Tambahkan kolom ID PROGRAM dengan tipe unsignedBigInteger dan set nullable
            $table->unsignedBigInteger('id_program')->nullable(); 

            // PERBAIKAN: Semua kolom penting diizinkan NULL saat draft
            $table->string('registration_number', 20)->unique()->nullable();
            $table->enum('registration_status', ['draft', 'submitted', 'reviewed', 'approved', 'rejected'])->default('draft');
            $table->string('full_name')->nullable();
            $table->enum('gender', ['Laki-laki', 'Perempuan'])->nullable();
            $table->string('religion', 20)->nullable();
            $table->string('birth_place', 100)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('nik', 16)->unique()->nullable();
            $table->string('birth_certificate_number', 50)->nullable();
            $table->string('no_kk', 16)->nullable();
            $table->string('citizenship', 50)->nullable();
            $table->integer('birth_order')->nullable();
            $table->integer('number_of_siblings')->nullable();
            $table->text('full_address')->nullable();
            $table->string('dusun', 100)->nullable();
            $table->string('kelurahan', 100)->nullable();
            $table->string('kecamatan', 100)->nullable();
            $table->string('city_regency', 100)->nullable();
            $table->string('province', 100)->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->string('phone_number', 20)->nullable();
            $table->string('previous_school', 100)->nullable();
            $table->enum('graduation_status', ['Sudah Lulus', 'Belum Lulus'])->nullable();
            $table->string('last_ijazah', 20)->nullable();
            $table->timestamps();

            // 🔑 Tambahkan Definisi Foreign Key di sini (setelah kolom id_program dibuat)
            $table->foreign('id_user')->references('id_user')->on('users')->cascadeOnDelete();
            $table->unique('id_user');
            
            // Kunci asing ke tabel programs (Ini harusnya berhasil karena programs dibuat duluan)
            $table->foreign('id_program')
                ->references('id_program')
                ->on('programs')
                ->nullOnDelete(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applicant_profiles');
    }
};