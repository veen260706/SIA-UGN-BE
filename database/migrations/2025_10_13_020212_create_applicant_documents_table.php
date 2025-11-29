<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applicant_documents', function (Blueprint $table) {
            $table->id('id_document');
            $table->unsignedBigInteger('id_profile');
            $table->unsignedBigInteger('id_document_type');
            $table->string('file_path');
            $table->enum('verification_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->timestamp('upload_date');
            $table->timestamps();

            $table->foreign('id_profile')->references('id_profile')->on('applicant_profiles')->cascadeOnDelete();
            $table->foreign('id_document_type')->references('id_document_type')->on('document_types')->cascadeOnDelete();

            // Prevent duplicate document type per profile
            $table->unique(['id_profile', 'id_document_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applicant_documents');
    }
};