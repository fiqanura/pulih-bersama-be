<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasColumn('articles', 'image') && Schema::hasColumn('articles', 'image_url')) {
            // Backfill image_url from legacy image column if needed
            DB::statement("UPDATE articles SET image_url = CASE WHEN image LIKE 'http%' THEN image ELSE CONCAT('/storage/', image) END WHERE image_url IS NULL AND image IS NOT NULL");
        }

        Schema::table('articles', function (Blueprint $table) {
            $dropColumns = [];

            if (Schema::hasColumn('articles', 'image')) {
                $dropColumns[] = 'image';
            }

            if (Schema::hasColumn('articles', 'summary')) {
                $dropColumns[] = 'summary';
            }

            if ($dropColumns !== []) {
                $table->dropColumn($dropColumns);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            if (!Schema::hasColumn('articles', 'image')) {
                $table->string('image')->nullable()->after('content');
            }

            if (!Schema::hasColumn('articles', 'summary')) {
                $table->text('summary')->nullable()->after('category');
            }
        });
    }
};
