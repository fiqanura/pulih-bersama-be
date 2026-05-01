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
                $table->foreignId('user_id')->constrained()->onDelete('cascade');

                // Fields required by admin endpoints
                $table->string('diagnosis')->nullable();
                $table->string('risk_level')->nullable();

                // Backward compatible fields (existing app payload)
                $table->string('diagnosis_result')->nullable();
                $table->integer('total_score')->nullable();
                $table->json('full_results')->nullable();

                $table->timestamps();
            });

            return;
        }

        Schema::table('diagnoses', function (Blueprint $table) {
            if (!Schema::hasColumn('diagnoses', 'user_id')) {
                $table->foreignId('user_id')->after('id')->constrained()->onDelete('cascade');
            }

            if (!Schema::hasColumn('diagnoses', 'diagnosis')) {
                $table->string('diagnosis')->nullable()->after('user_id');
            }

            if (!Schema::hasColumn('diagnoses', 'risk_level')) {
                $table->string('risk_level')->nullable()->after('diagnosis');
            }

            if (!Schema::hasColumn('diagnoses', 'diagnosis_result')) {
                $table->string('diagnosis_result')->nullable()->after('risk_level');
            }

            if (!Schema::hasColumn('diagnoses', 'total_score')) {
                $table->integer('total_score')->nullable()->after('diagnosis_result');
            }

            if (!Schema::hasColumn('diagnoses', 'full_results')) {
                $table->json('full_results')->nullable()->after('total_score');
            }

            if (!Schema::hasColumn('diagnoses', 'created_at')) {
                $table->timestamps();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Non-destructive: do not drop table/columns on rollback.
    }
};
