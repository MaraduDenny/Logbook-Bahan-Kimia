<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bahan_kimias', function (Blueprint $table) {
            $table->id();
            $table->string('nomor')->unique()->nullable();
            $table->string('nama_bahan');
            $table->string('rumus_kimia')->nullable();
            $table->integer('stok')->default(0);
            $table->string('satuan'); // misalnya Liter, Kg, ml
            $table->string('kemasan')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bahan_kimias');
    }
};