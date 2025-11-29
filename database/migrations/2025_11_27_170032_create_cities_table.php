<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cities', function (Blueprint $table) {
            $table->unsignedMediumInteger('id_city')->primary(); // Menggunakan tipe medium
            $table->unsignedSmallInteger('id_province'); // Kunci asing ke provinces
            $table->string('name', 150);
            $table->string('type', 20); // 'Kabupaten' atau 'Kota'
            $table->timestamps();

            // Definisi Foreign Key
            $table->foreign('id_province')
                  ->references('id_province')
                  ->on('provinces')
                  ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cities');
    }
};