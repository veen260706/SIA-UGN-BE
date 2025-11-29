<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applicant_achievements', function (Blueprint $table) {
            $table->id('id_achievement');
            $table->unsignedBigInteger('id_profile');
            $table->string('achievement_name');
            $table->year('year')->nullable();
            $table->string('achievement_type', 50)->nullable();
            $table->enum('achievement_level', ['Sekolah', 'Kecamatan', 'Kabupaten/Kota', 'Provinsi', 'Nasional', 'Internasional'])->nullable();
            $table->string('organizer', 100)->nullable();
            $table->string('ranking', 50)->nullable();
            $table->string('certificate_path')->nullable();
            $table->timestamps();

            $table->foreign('id_profile')->references('id_profile')->on('applicant_profiles')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applicant_achievements');
    }
};