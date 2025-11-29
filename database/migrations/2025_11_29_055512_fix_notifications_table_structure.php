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
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Pendaftar yang menerima
            $table->string('title');
            $table->text('message');
            $table->enum('type', ['info', 'warning', 'important', 'success'])->default('info');
            $table->boolean('is_read')->default(false);
            $table->foreignId('sent_by')->constrained('users')->onDelete('cascade'); // Admin/Manager yang kirim
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'is_read']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('notifications');
    }
};