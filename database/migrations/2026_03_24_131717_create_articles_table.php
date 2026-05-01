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
    Schema::create('articles', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('category');
        $table->longText('content');
        $table->string('url')->nullable();
        $table->string('image_url')->nullable();
        // Tambahkan 'date' karena di React kamu mengirim data tanggal
        $table->date('date'); 
        $table->timestamps(); // Ini otomatis membuat created_at & updated_at
    });
}
    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
