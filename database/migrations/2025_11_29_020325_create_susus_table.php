<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('susus', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_id')->unique();
            $table->string('merek');
            $table->string('umur');
            
            // KOLOM BARU (DATA REAL)
            $table->string('dha')->nullable();
            $table->string('protein')->nullable();
            $table->string('kalsium')->nullable();
            $table->string('zat_besi')->nullable();
            $table->string('serat')->nullable();
            $table->bigInteger('harga')->nullable(); // Harga pakai angka besar
            $table->string('gula')->nullable();
            $table->string('lemak')->nullable();
            
            $table->timestamps();
        });

        // ... kode tabel kriteria biarkan saja ...
    }

    public function down(): void
    {
        Schema::dropIfExists('susus');
    }
};