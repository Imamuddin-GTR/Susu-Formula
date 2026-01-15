<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kriterias', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique(); // Contoh: C1, C2
            $table->string('nama');           // Contoh: Harga, Kandungan Gula
            $table->string('atribut');        // Benefit atau Cost
            $table->float('bobot');           // Contoh: 0.25 atau 25
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kriterias');
    }
};