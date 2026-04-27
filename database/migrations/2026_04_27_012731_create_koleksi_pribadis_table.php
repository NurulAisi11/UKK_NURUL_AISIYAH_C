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
        Schema::create('koleksi_pribadis', function (Blueprint $table) {
<<<<<<< HEAD
    $table->id('KoleksiID');

    $table->unsignedBigInteger('UserID');   // WAJIB ADA
    $table->unsignedBigInteger('BukuID');   // kalau ada relasi ke buku

    $table->timestamps();

    // RELASI
    $table->foreign('UserID')->references('UserID')->on('users')->onDelete('cascade');
    $table->foreign('BukuID')->references('BukuID')->on('bukus')->onDelete('cascade');
});
=======
            $table->id('KoleksiID');
            $table->foreign('UserID')->references('UserID')->on('users');
            $table->foreign('BukuID')->references('BukuID')->on('bukus');
            $table->timestamps();
        });
>>>>>>> 42a609b5a0f9e0ec9ec64cb2cac26939fc08b676
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('koleksi_pribadis');
    }
};
