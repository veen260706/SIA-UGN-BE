<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('review_logs', function (Blueprint $table) {
            $table->id('id_log');
            $table->unsignedBigInteger('id_profile');
            $table->unsignedBigInteger('id_reviewer');
            $table->timestamp('review_date');
            $table->text('notes')->nullable();
            $table->string('status_at_review', 50);
            $table->timestamps();

            $table->foreign('id_profile')->references('id_profile')->on('applicant_profiles')->cascadeOnDelete();
            $table->foreign('id_reviewer')->references('id_user')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review_logs');
    }
};