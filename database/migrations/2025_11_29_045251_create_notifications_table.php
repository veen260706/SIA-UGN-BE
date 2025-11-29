<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('message');
            $table->enum('target_audience', [
                'All Applicants',
                'Pending Applicants', 
                'Approved Applicants',
                'Rejected Applicants'
            ])->default('All Applicants');
            $table->foreignId('sent_by')->constrained('users')->onDelete('cascade'); // Manager yang kirim
            $table->timestamps();
            
            $table->index(['target_audience', 'created_at']);
        });

        // Tabel pivot untuk tracking notifikasi yang sudah dibaca per user
        Schema::create('notification_reads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('notification_id')->constrained('notifications')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            
            $table->unique(['notification_id', 'user_id']);
            $table->index(['user_id', 'read_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('notification_reads');
        Schema::dropIfExists('notifications');
    }
};