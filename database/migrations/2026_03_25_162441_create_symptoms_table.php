<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('symptoms', function (Blueprint $table) {
        $table->id();
        $table->string('code');     // Untuk "G001"
        $table->string('text');     // Untuk "Deskripsi Gejala"
        $table->float('weight');    // Untuk "0.8"
        $table->string('category'); // Untuk "Kategori"
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('symptoms');
    }
};
