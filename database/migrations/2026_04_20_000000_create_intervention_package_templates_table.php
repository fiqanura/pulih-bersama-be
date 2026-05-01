<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('intervention_package_templates', function (Blueprint $table) {
            $table->id();
            $table->string('canonical_category');
            $table->enum('risk_level', ['Sedang', 'Berat']);
            $table->string('package_name');
            $table->string('category_tag');
            $table->text('system_message');
            $table->timestamps();

            $table->unique(['canonical_category', 'risk_level'], 'uq_template_category_risk');
            $table->index(['canonical_category', 'risk_level'], 'idx_template_category_risk');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('intervention_package_templates');
    }
};
