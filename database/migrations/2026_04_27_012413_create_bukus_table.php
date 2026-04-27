<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
<<<<<<< HEAD
    public function up(): void
    {
        Schema::create('bukus', function (Blueprint $table) {
            $table->id('BukuID');
            $table->string('Judul');
            $table->string('Penulis');
            $table->string('Penerbit');
            $table->integer('TahunTerbit');
=======
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bukus', function (Blueprint $table) {
            $table->id();
>>>>>>> 42a609b5a0f9e0ec9ec64cb2cac26939fc08b676
            $table->timestamps();
        });
    }

<<<<<<< HEAD
=======
    /**
     * Reverse the migrations.
     */
>>>>>>> 42a609b5a0f9e0ec9ec64cb2cac26939fc08b676
    public function down(): void
    {
        Schema::dropIfExists('bukus');
    }
<<<<<<< HEAD
};
=======
};
>>>>>>> 42a609b5a0f9e0ec9ec64cb2cac26939fc08b676
