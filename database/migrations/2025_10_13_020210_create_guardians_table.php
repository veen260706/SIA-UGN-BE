<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guardians', function (Blueprint $table) {
            $table->id('id_guardian');
            $table->unsignedBigInteger('id_profile');
            $table->enum('relationship_type', ['Father', 'Mother', 'Guardian']);
            $table->string('full_name');
            $table->text('address')->nullable();
            $table->string('phone_number', 20)->nullable();
            $table->string('occupation', 100)->nullable();
            $table->string('last_education', 50)->nullable();
            $table->string('income_range', 50)->nullable();
            $table->timestamps();

            $table->foreign('id_profile')->references('id_profile')->on('applicant_profiles')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guardians');
    }
};