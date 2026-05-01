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
        if (!Schema::hasTable('diagnoses')) {
            Schema::create('diagnoses', function (Blueprint $table) {
                $table->id();
                $table->timestamps();
            });
        }

        Schema::table('diagnoses', function (Blueprint $table) {
            if (!Schema::hasColumn('diagnoses', 'user_id')) {
                $table->foreignId('user_id')->after('id')->constrained()->onDelete('cascade');
            }
            if (!Schema::hasColumn('diagnoses', 'diagnosis_result')) {
                $table->string('diagnosis_result')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('diagnoses', 'total_score')) {
                $table->integer('total_score')->nullable()->after('diagnosis_result');
            }
            if (!Schema::hasColumn('diagnoses', 'full_results')) {
                $table->json('full_results')->nullable()->after('total_score');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Non-destructive: keep existing data.
    }
};