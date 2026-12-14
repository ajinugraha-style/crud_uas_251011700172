<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perabots', function (Blueprint $table) {
            $table->id();
            $table->string('id_perabot')->unique();
            $table->string('gambar')->nullable();
            $table->string('nama_perabot');
            $table->string('bahan');
            $table->string('ukuran');
            $table->unsignedBigInteger('harga');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perabots');
    }
};