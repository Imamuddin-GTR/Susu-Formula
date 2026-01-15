<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilais', function (Blueprint $table) {
            $table->id();
            // Menghubungkan dengan tabel Susu
            $table->foreignId('susu_id')->constrained('susus')->onDelete('cascade');
            // Menghubungkan dengan tabel Kriteria
            $table->foreignId('kriteria_id')->constrained('kriterias')->onDelete('cascade');
            // Nilai yang diinput
            $table->float('nilai'); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilais');
    }
};