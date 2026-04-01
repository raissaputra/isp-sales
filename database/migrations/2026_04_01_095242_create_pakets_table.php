<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pakets', function (Blueprint $table) {
            $table->id();
            $table->string('nama'); // Kolom untuk Nama Paket (contoh: Paket Bronze)
            $table->string('kecepatan'); // Kolom kecepatan (contoh: 20 Mbps)
            $table->integer('harga'); // Kolom harga (contoh: 250000)
            $table->string('status')->default('aktif'); // Kolom status (aktif/promo)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pakets');
    }
};
