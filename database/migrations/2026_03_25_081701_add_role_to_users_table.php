<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan Perubahan (Tambah Kolom)
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Kita tambah kolom 'role', default-nya adalah 'user'
            // Kita taruh setelah kolom 'phone' agar rapi
            $table->string('role')->default('user')->after('phone');
        });
    }

    /**
     * Batalkan Perubahan (Hapus Kolom)
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};